<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $categories = Category::query()
            ->withCount(['coachings', 'exams'])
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

        return view('categories.index', compact('categories', 'search'));
    }

    public function create(): View
    {
        return view('categories.create', ['category' => new Category()]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['slug'] = $this->generateUniqueSlug($validated['name']);
        Category::create($validated);

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $validated = $request->validated();
        if ($category->name !== $validated['name']) {
            $validated['slug'] = $this->generateUniqueSlug($validated['name'], $category->id);
        }
        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }

    public function export(): Response
    {
        $rows = Category::orderBy('sort_order')->orderBy('name')->get();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="categories.csv"',
        ];

        $callback = function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['name', 'slug', 'icon', 'description', 'status', 'sort_order']);
            foreach ($rows as $row) {
                fputcsv($handle, [$row->name, $row->slug, $row->icon, $row->description, $row->status, $row->sort_order]);
            }
            fclose($handle);
        };

        return response()->streamDownload($callback, 'categories.csv', $headers);
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $report = [
            'imported' => 0,
            'skipped' => 0,
            'errors' => [],
        ];

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        $headers = fgetcsv($handle);

        if (! $headers) {
            fclose($handle);

            return redirect()->route('categories.index')->with('import_report', [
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
            $name = trim((string) ($row['name'] ?? ''));

            if ($name === '') {
                $report['errors'][] = [
                    'row' => $rowNumber,
                    'message' => 'Name is required.',
                ];
                $report['skipped']++;
                continue;
            }

            $slug = trim((string) ($row['slug'] ?? '')) ?: $this->generateUniqueSlug($name);
            Category::updateOrCreate(
                ['slug' => $slug],
                [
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

        return redirect()->route('categories.index')->with('import_report', $report)->with('success', 'Categories imported successfully.');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug !== '' ? $baseSlug : 'category';
        $counter = 1;

        while (Category::query()->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
