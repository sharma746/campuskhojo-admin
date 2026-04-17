<x-app-layout>
    <x-slot name="header">
        <div class="row align-items-center g-4">
            <div class="col-lg-8 position-relative">
                <div class="hero-chip mb-3">college management</div>
                <h1 class="display-6 fw-bold mb-3">Manage college listings</h1>
                <p class="mb-0 fs-5 text-white-50">Maintain colleges, images, logos, and multiple courses from one admin section.</p>
            </div>
            <div class="col-lg-4 position-relative text-lg-end">
                <a href="{{ route('colleges.create') }}" class="btn btn-warning btn-lg px-4">Add College</a>
            </div>
        </div>
    </x-slot>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card dashboard-card mb-4">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('colleges.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-6">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" id="search" name="search" class="form-control" value="{{ $search }}" placeholder="Search by college name, city, email, phone">
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                        <a href="{{ route('colleges.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card dashboard-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3">Image</th>
                                <th class="py-3">College</th>
                                <th class="py-3">Courses</th>
                                <th class="py-3">Contact</th>
                                <th class="py-3">Location</th>
                                <th class="py-3">Status</th>
                                <th class="py-3 text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($colleges as $college)
                                <tr>
                                    <td class="px-4">
                                        @if ($college->image)
                                            <img src="{{ asset($college->image) }}" alt="{{ $college->name }}" class="rounded-3 border" style="width: 64px; height: 64px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded-3 border d-inline-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">N/A</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $college->name }}</div>
                                        <div class="small text-muted">{{ $college->slug }}</div>
                                    </td>
                                    <td>{{ $college->courses_count }}</td>
                                    <td>
                                        <div>{{ $college->phone ?: 'N/A' }}</div>
                                        <div class="small text-muted">{{ $college->email ?: 'N/A' }}</div>
                                    </td>
                                    <td>{{ trim(($college->city ?: '') . ', ' . ($college->state ?: ''), ', ') ?: 'N/A' }}</td>
                                    <td><span class="badge {{ $college->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($college->status) }}</span></td>
                                    <td class="text-end pe-4">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('colleges.edit', $college) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form method="POST" action="{{ route('colleges.destroy', $college) }}" onsubmit="return confirm('Are you sure you want to delete this college?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center py-5 text-muted">No college records found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($colleges->hasPages())
                <div class="card-footer bg-white border-0 pt-3">{{ $colleges->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
