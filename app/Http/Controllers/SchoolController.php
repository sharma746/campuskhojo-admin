<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSchoolRequest;
use App\Http\Requests\UpdateSchoolRequest;
use App\Models\School;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SchoolController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = trim((string) $request->input('status', ''));

        $schools = School::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($innerQuery) use ($search) {
                    $innerQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%')
                        ->orWhere('city', 'like', '%' . $search . '%')
                        ->orWhere('state', 'like', '%' . $search . '%')
                        ->orWhere('board', 'like', '%' . $search . '%')
                        ->orWhere('medium', 'like', '%' . $search . '%');
                });
            })
            ->when(in_array($status, [School::STATUS_ACTIVE, School::STATUS_INACTIVE], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('schools.index', compact('schools', 'search', 'status'));
    }

    public function create(): View
    {
        return view('schools.create', [
            'school' => new School(),
        ]);
    }

    public function store(StoreSchoolRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        School::create([
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug($validated['name']),
            'image' => $this->storeFile($request, 'image', 'uploads/schools/images'),
            'logo' => $request->hasFile('logo') ? $this->storeFile($request, 'logo', 'uploads/schools/logos') : null,
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'website' => $validated['website'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'board' => $validated['board'] ?? null,
            'medium' => $validated['medium'] ?? null,
            'school_type' => $validated['school_type'] ?? null,
            'status' => $validated['status'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('schools.index')->with('success', 'School created successfully.');
    }

    public function edit(School $school): View
    {
        return view('schools.edit', compact('school'));
    }

    public function update(UpdateSchoolRequest $request, School $school): RedirectResponse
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
            'board' => $validated['board'] ?? null,
            'medium' => $validated['medium'] ?? null,
            'school_type' => $validated['school_type'] ?? null,
            'status' => $validated['status'],
            'description' => $validated['description'] ?? null,
        ];

        if ($school->name !== $validated['name']) {
            $payload['slug'] = $this->generateUniqueSlug($validated['name'], $school->id);
        }

        if ($request->hasFile('image')) {
            $this->deleteFile($school->image);
            $payload['image'] = $this->storeFile($request, 'image', 'uploads/schools/images');
        }

        if ($request->hasFile('logo')) {
            $this->deleteFile($school->logo);
            $payload['logo'] = $this->storeFile($request, 'logo', 'uploads/schools/logos');
        }

        $school->update($payload);

        return redirect()->route('schools.index')->with('success', 'School updated successfully.');
    }

    public function destroy(School $school): RedirectResponse
    {
        $this->deleteFile($school->image);
        $this->deleteFile($school->logo);
        $school->delete();

        return redirect()->route('schools.index')->with('success', 'School deleted successfully.');
    }

    protected function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            School::query()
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
