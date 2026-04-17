<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCollegeRequest;
use App\Http\Requests\UpdateCollegeRequest;
use App\Models\College;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CollegeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = trim((string) $request->input('status', ''));

        $colleges = College::withCount('courses')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($innerQuery) use ($search) {
                    $innerQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%')
                        ->orWhere('city', 'like', '%' . $search . '%')
                        ->orWhere('state', 'like', '%' . $search . '%');
                });
            })
            ->when(in_array($status, [College::STATUS_ACTIVE, College::STATUS_INACTIVE], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('colleges.index', compact('colleges', 'search', 'status'));
    }

    public function create(): View
    {
        return view('colleges.create', [
            'college' => new College(),
            'courses' => [['course_name' => '', 'fees' => '', 'duration' => '']],
        ]);
    }

    public function store(StoreCollegeRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $college = College::create([
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug($validated['name']),
            'image' => $this->storeFile($request, 'image', 'uploads/colleges/images'),
            'logo' => $request->hasFile('logo') ? $this->storeFile($request, 'logo', 'uploads/colleges/logos') : null,
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'website' => $validated['website'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'status' => $validated['status'],
            'description' => $validated['description'] ?? null,
        ]);

        $college->courses()->createMany($this->prepareCourses($validated['courses']));

        return redirect()->route('colleges.index')->with('success', 'College created successfully.');
    }

    public function edit(College $college): View
    {
        $college->load('courses');

        return view('colleges.edit', [
            'college' => $college,
            'courses' => $college->courses->map(function ($course) {
                return [
                    'course_name' => $course->course_name,
                    'fees' => $course->fees,
                    'duration' => $course->duration,
                ];
            })->values()->all(),
        ]);
    }

    public function update(UpdateCollegeRequest $request, College $college): RedirectResponse
    {
        $validated = $request->validated();

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'website' => $validated['website'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'status' => $validated['status'],
            'description' => $validated['description'] ?? null,
        ];

        if ($college->name !== $validated['name']) {
            $payload['slug'] = $this->generateUniqueSlug($validated['name'], $college->id);
        }

        if ($request->hasFile('image')) {
            $this->deleteFile($college->image);
            $payload['image'] = $this->storeFile($request, 'image', 'uploads/colleges/images');
        }

        if ($request->hasFile('logo')) {
            $this->deleteFile($college->logo);
            $payload['logo'] = $this->storeFile($request, 'logo', 'uploads/colleges/logos');
        }

        $college->update($payload);
        $college->courses()->delete();
        $college->courses()->createMany($this->prepareCourses($validated['courses']));

        return redirect()->route('colleges.index')->with('success', 'College updated successfully.');
    }

    public function destroy(College $college): RedirectResponse
    {
        $this->deleteFile($college->image);
        $this->deleteFile($college->logo);
        $college->courses()->delete();
        $college->delete();

        return redirect()->route('colleges.index')->with('success', 'College deleted successfully.');
    }

    protected function prepareCourses(array $courses): array
    {
        return collect($courses)
            ->filter(function ($course) {
                return ! empty($course['course_name']);
            })
            ->map(function ($course) {
                return [
                    'course_name' => $course['course_name'],
                    'fees' => $course['fees'] !== null && $course['fees'] !== '' ? $course['fees'] : null,
                    'duration' => $course['duration'] ?? null,
                ];
            })
            ->values()
            ->all();
    }

    protected function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            College::query()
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

        return $directory . '/' . $filename;
    }

    protected function deleteFile(?string $path): void
    {
        if (! $path) {
            return;
        }

        $fullPath = public_path($path);

        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}
