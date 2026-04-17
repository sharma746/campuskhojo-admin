<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCoachingRequest;
use App\Http\Requests\UpdateCoachingRequest;
use App\Models\Category;
use App\Models\Coaching;
use App\Models\Exam;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class CoachingController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = trim((string) $request->input('status', ''));
        $featured = trim((string) $request->input('featured', ''));

        $coachings = Coaching::query()
            ->with(['categories:id,name', 'exams:id,name'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($innerQuery) use ($search) {
                    $innerQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%')
                        ->orWhere('city', 'like', '%' . $search . '%')
                        ->orWhere('state', 'like', '%' . $search . '%')
                        ->orWhere('course_name', 'like', '%' . $search . '%')
                        ->orWhere('short_description', 'like', '%' . $search . '%');
                });
            })
            ->when(in_array($status, [Coaching::STATUS_ACTIVE, Coaching::STATUS_INACTIVE], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($featured === 'yes', fn ($query) => $query->where('is_featured', true))
            ->when($featured === 'no', fn ($query) => $query->where('is_featured', false))
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('coachings.index', [
            'coachings' => $coachings,
            'search' => $search,
            'status' => $status,
            'featured' => $featured,
        ]);
    }

    public function create(): View
    {
        return view('coachings.create', $this->formData(new Coaching()));
    }

    public function store(StoreCoachingRequest $request): RedirectResponse
    {
        $validated = $this->prepareValidatedData($request);
        $validated['slug'] = $this->generateUniqueSlug($validated['name']);

        $coaching = Coaching::create(Arr::except($validated, ['category_ids', 'exam_ids']));
        $this->syncRelationships($coaching, $validated);

        return redirect()->route('coachings.index')->with('success', 'Coaching created successfully.');
    }

    public function edit(Coaching $coaching): View
    {
        $coaching->load(['categories:id,name', 'exams:id,name']);
        return view('coachings.edit', $this->formData($coaching));
    }

    public function update(UpdateCoachingRequest $request, Coaching $coaching): RedirectResponse
    {
        $validated = $this->prepareValidatedData($request, $coaching);

        if ($coaching->name !== $validated['name']) {
            $validated['slug'] = $this->generateUniqueSlug($validated['name'], $coaching->id);
        }

        $coaching->update(Arr::except($validated, ['category_ids', 'exam_ids']));
        $this->syncRelationships($coaching, $validated);

        return redirect()->route('coachings.index')->with('success', 'Coaching updated successfully.');
    }

    public function destroy(Coaching $coaching): RedirectResponse
    {
        foreach (['image', 'featured_image', 'cover_image', 'brochure'] as $field) {
            if ($coaching->{$field}) {
                $this->deleteFile($coaching->{$field});
            }
        }

        $coaching->delete();

        return redirect()->route('coachings.index')->with('success', 'Coaching deleted successfully.');
    }

    public function export(): Response
    {
        $rows = Coaching::with(['categories:id,name', 'exams:id,name'])->orderBy('sort_order')->orderBy('name')->get();
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="coachings.csv"'];

        $callback = function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['name', 'slug', 'phone', 'email', 'address', 'city', 'state', 'course_name', 'fees', 'lowest_fees', 'highest_fees', 'mode', 'status', 'description', 'short_description', 'meta_title', 'meta_description', 'website_url', 'google_map_link', 'established_year', 'sort_order', 'is_featured', 'is_verified', 'categories', 'exams']);
            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->name,
                    $row->slug,
                    $row->phone,
                    $row->email,
                    $row->address,
                    $row->city,
                    $row->state,
                    $row->course_name,
                    $row->fees,
                    $row->lowest_fees,
                    $row->highest_fees,
                    $row->mode,
                    $row->status,
                    $row->description,
                    $row->short_description,
                    $row->meta_title,
                    $row->meta_description,
                    $row->website_url,
                    $row->google_map_link,
                    $row->established_year,
                    $row->sort_order,
                    $row->is_featured ? '1' : '0',
                    $row->is_verified ? '1' : '0',
                    $row->categories->pluck('name')->implode(' | '),
                    $row->exams->pluck('name')->implode(' | '),
                ]);
            }
            fclose($handle);
        };

        return response()->streamDownload($callback, 'coachings.csv', $headers);
    }

    public function sample(): Response
    {
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="coachings-sample.csv"'];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['name', 'slug', 'phone', 'email', 'address', 'city', 'state', 'course_name', 'fees', 'lowest_fees', 'highest_fees', 'mode', 'status', 'description', 'short_description', 'meta_title', 'meta_description', 'website_url', 'google_map_link', 'established_year', 'sort_order', 'is_featured', 'is_verified', 'categories', 'exams']);
            fputcsv($handle, ['Patna Career Point', 'patna-career-point', '9123456701', 'info@example.com', 'Boring Road, Patna', 'Patna', 'Bihar', 'IIT-JEE', '45000', '40000', '55000', 'offline', 'active', 'Engineering coaching', 'Short summary', 'Best IIT coaching', 'Best IIT coaching in Patna', 'https://example.com', 'https://maps.google.com', '2014', '1', '1', '1', 'Engineering', 'IIT JEE']);
            fclose($handle);
        };

        return response()->streamDownload($callback, 'coachings-sample.csv', $headers);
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

            return redirect()->route('coachings.index')->with('import_report', [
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
            $categoryIds = $this->resolveCategoryIds((string) ($row['categories'] ?? ''));
            $examIds = $this->resolveExamIds((string) ($row['exams'] ?? ''));

            if (! empty($row['categories']) && empty($categoryIds)) {
                $report['errors'][] = [
                    'row' => $rowNumber,
                    'message' => 'No matching categories were found for the categories column.',
                ];
            }

            if (! empty($row['exams']) && empty($examIds)) {
                $report['errors'][] = [
                    'row' => $rowNumber,
                    'message' => 'No matching exams were found for the exams column.',
                ];
            }

            $coaching = Coaching::updateOrCreate(
                ['slug' => $slug],
                Arr::except([
                    'name' => $name,
                    'phone' => trim((string) ($row['phone'] ?? '')) ?: null,
                    'email' => trim((string) ($row['email'] ?? '')) ?: null,
                    'address' => trim((string) ($row['address'] ?? '')) ?: null,
                    'city' => trim((string) ($row['city'] ?? '')) ?: null,
                    'state' => trim((string) ($row['state'] ?? '')) ?: null,
                    'course_name' => trim((string) ($row['course_name'] ?? '')) ?: null,
                    'fees' => $row['fees'] ?? null,
                    'lowest_fees' => $row['lowest_fees'] ?? null,
                    'highest_fees' => $row['highest_fees'] ?? null,
                    'mode' => trim((string) ($row['mode'] ?? '')) ?: 'offline',
                    'status' => in_array(($row['status'] ?? 'active'), [Coaching::STATUS_ACTIVE, Coaching::STATUS_INACTIVE], true) ? $row['status'] : Coaching::STATUS_ACTIVE,
                    'description' => trim((string) ($row['description'] ?? '')) ?: null,
                    'short_description' => trim((string) ($row['short_description'] ?? '')) ?: null,
                    'meta_title' => trim((string) ($row['meta_title'] ?? '')) ?: null,
                    'meta_description' => trim((string) ($row['meta_description'] ?? '')) ?: null,
                    'website_url' => trim((string) ($row['website_url'] ?? '')) ?: null,
                    'google_map_link' => trim((string) ($row['google_map_link'] ?? '')) ?: null,
                    'established_year' => $row['established_year'] ?? null,
                    'sort_order' => $row['sort_order'] ?? 0,
                    'is_featured' => $this->toBooleanString($row['is_featured'] ?? false),
                    'is_verified' => $this->toBooleanString($row['is_verified'] ?? false),
                ], ['categories', 'exams']),
            );

            $coaching->categories()->sync($categoryIds);
            $coaching->exams()->sync($examIds);
            $report['imported']++;
        }

        fclose($handle);

        return redirect()->route('coachings.index')->with('import_report', $report)->with('success', 'Coachings imported successfully.');
    }

    protected function formData(Coaching $coaching): array
    {
        return [
            'coaching' => $coaching,
            'categories' => Category::orderBy('sort_order')->orderBy('name')->get(['id', 'name']),
            'exams' => Exam::with('category:id,name')->orderBy('sort_order')->orderBy('name')->get(['id', 'category_id', 'name']),
        ];
    }

    protected function prepareValidatedData(Request $request, ?Coaching $coaching = null): array
    {
        $validated = $request->validated();

        foreach (['is_featured', 'is_verified'] as $field) {
            $validated[$field] = $request->boolean($field);
        }

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['review_count'] = $validated['review_count'] ?? 0;

        if (empty($validated['lowest_fees']) && ! empty($validated['fees'])) {
            $validated['lowest_fees'] = $validated['fees'];
        }

        if (empty($validated['highest_fees']) && ! empty($validated['fees'])) {
            $validated['highest_fees'] = $validated['fees'];
        }

        foreach (['image', 'featured_image', 'cover_image'] as $field) {
            if ($request->hasFile($field)) {
                if ($coaching && $coaching->{$field}) {
                    $this->deleteFile($coaching->{$field});
                }

                $validated[$field] = $this->storeFile($request, $field, 'uploads/coachings');
            } elseif (! $coaching && $field !== 'image') {
                $validated[$field] = null;
            }
        }

        if ($request->hasFile('brochure')) {
            if ($coaching && $coaching->brochure) {
                $this->deleteFile($coaching->brochure);
            }

            $validated['brochure'] = $this->storeFile($request, 'brochure', 'uploads/coachings/brochures');
        } elseif (! $coaching) {
            $validated['brochure'] = null;
        }

        return $validated;
    }

    protected function syncRelationships(Coaching $coaching, array $validated): void
    {
        $coaching->categories()->sync($validated['category_ids'] ?? []);
        $coaching->exams()->sync($validated['exam_ids'] ?? []);
    }

    protected function resolveCategoryIds(string $value): array
    {
        $names = array_filter(array_map('trim', preg_split('/[|,]/', $value) ?: []));
        if ($names === []) {
            return [];
        }

        return Category::query()->whereIn('name', $names)->pluck('id')->all();
    }

    protected function resolveExamIds(string $value): array
    {
        $names = array_filter(array_map('trim', preg_split('/[|,]/', $value) ?: []));
        if ($names === []) {
            return [];
        }

        return Exam::query()->whereIn('name', $names)->pluck('id')->all();
    }

    protected function toBooleanString(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        return in_array(strtolower(trim((string) $value)), ['1', 'true', 'yes', 'y', 'on'], true);
    }

    protected function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug !== '' ? $baseSlug : 'coaching';
        $counter = 1;

        while (
            Coaching::query()
                ->when($ignoreId !== null, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    protected function storeFile(Request $request, string $field, string $directory): string
    {
        $file = $request->file($field);
        $filename = time() . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $destination = public_path($directory);

        if (! is_dir($destination)) {
            mkdir($destination, 0755, true);
        }

        $file->move($destination, $filename);

        return trim($directory . '/' . $filename, '/');
    }

    protected function deleteFile(?string $filePath): void
    {
        if (! $filePath) {
            return;
        }

        $fullPath = public_path($filePath);

        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}
