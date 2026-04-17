<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExamRequest;
use App\Http\Requests\UpdateExamRequest;
use App\Models\Category;
use App\Models\Exam;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class ExamController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $exams = Exam::query()
            ->with('category:id,name')
            ->withCount('coachings')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', '%' . $search . '%')
                        ->orWhere('slug', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('exams.index', compact('exams', 'search'));
    }

    public function create(): View
    {
        return view('exams.create', [
            'exam' => new Exam(),
            'categories' => Category::orderBy('sort_order')->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(StoreExamRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['slug'] = $this->generateUniqueSlug($validated['name']);
        Exam::create($validated);

        return redirect()->route('exams.index')->with('success', 'Exam created successfully.');
    }

    public function edit(Exam $exam): View
    {
        return view('exams.edit', [
            'exam' => $exam,
            'categories' => Category::orderBy('sort_order')->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(UpdateExamRequest $request, Exam $exam): RedirectResponse
    {
        $validated = $request->validated();
        if ($exam->name !== $validated['name']) {
            $validated['slug'] = $this->generateUniqueSlug($validated['name'], $exam->id);
        }
        $exam->update($validated);

        return redirect()->route('exams.index')->with('success', 'Exam updated successfully.');
    }

    public function destroy(Exam $exam): RedirectResponse
    {
        $exam->delete();
        return redirect()->route('exams.index')->with('success', 'Exam deleted successfully.');
    }

    public function export(): Response
    {
        $rows = Exam::with('category:id,name')->orderBy('sort_order')->orderBy('name')->get();
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="exams.csv"'];

        $callback = function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['name', 'slug', 'category', 'icon', 'description', 'status', 'sort_order']);
            foreach ($rows as $row) {
                fputcsv($handle, [$row->name, $row->slug, optional($row->category)->name, $row->icon, $row->description, $row->status, $row->sort_order]);
            }
            fclose($handle);
        };

        return response()->streamDownload($callback, 'exams.csv', $headers);
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate(['csv_file' => ['required', 'file', 'mimes:csv,txt']]);

        $report = [
            'imported' => 0,
            'skipped' => 0,
            'errors' => [],
        ];

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        $headers = fgetcsv($handle);

        if (! $headers) {
            fclose($handle);

            return redirect()->route('exams.index')->with('import_report', [
                'imported' => 0,
                'skipped' => 0,
                'errors' => [['row' => 1, 'message' => 'CSV header row is missing or empty.']],
            ]);
        }

        $headers = array_map(fn ($header) => strtolower(trim((string) $header)), $headers);

        $rowNumber = 1;
        while (($line = fgetcsv($handle)) !== false) {
            $rowNumber++;

            if (count($headers) !== count($line)) {
                $report['errors'][] = [
                    'row' => $rowNumber,
                    'message' => 'Column count does not match header count.',
                ];
                $report['skipped']++;
                continue;
            }

            $row = array_combine($headers, $line);
            $name = trim($row['name']);
            if ($name === '') {
                $report['errors'][] = [
                    'row' => $rowNumber,
                    'message' => 'Name is required.',
                ];
                $report['skipped']++;
                continue;
            }

            $slug = trim((string) ($row['slug'] ?? '')) ?: $this->generateUniqueSlug($name);
            $categoryName = trim((string) ($row['category'] ?? ''));
            $categoryId = null;

            if ($categoryName !== '') {
                $categoryId = Category::query()->where('name', $categoryName)->value('id');
                if (! $categoryId) {
                    $report['errors'][] = [
                        'row' => $rowNumber,
                        'message' => "Category '{$categoryName}' was not found; exam imported without category.",
                    ];
                }
            }

            Exam::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categoryId,
                    'name' => $name,
                    'icon' => trim((string) ($row['icon'] ?? '')) ?: null,
                    'description' => trim((string) ($row['description'] ?? '')) ?: null,
                    'status' => in_array(($row['status'] ?? 'active'), ['active', 'inactive'], true) ? $row['status'] : 'active',
                    'sort_order' => (int) ($row['sort_order'] ?? 0),
                ]
            );

            $report['imported']++;
        }

        fclose($handle);

        return redirect()->route('exams.index')->with('import_report', $report)->with('success', 'Exams imported successfully.');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug !== '' ? $baseSlug : 'exam';
        $counter = 1;

        while (Exam::query()->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
