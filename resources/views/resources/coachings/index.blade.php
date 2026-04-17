<x-app-layout>
    <x-slot name="header">
        <div class="row align-items-center g-4">
            <div class="col-lg-8 position-relative">
                <div class="hero-chip mb-3">coaching management</div>
                <h1 class="display-6 fw-bold mb-3">Manage coaching listings</h1>
                <p class="mb-0 fs-5 text-white-50">Add, update, search, and maintain coaching records with categories, exams, featured flags, and SEO-ready metadata.</p>
            </div>
            <div class="col-lg-4 position-relative text-lg-end d-flex gap-2 justify-content-lg-end flex-wrap">
                <a href="{{ route('coachings.export') }}" class="btn btn-outline-light btn-lg px-4">Export CSV</a>
                <a href="{{ route('coachings.sample') }}" class="btn btn-outline-light btn-lg px-4">Sample CSV</a>
                <a href="{{ route('coachings.create') }}" class="btn btn-warning btn-lg px-4">Add Coaching</a>
            </div>
        </div>
    </x-slot>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('import_report'))
            @php($report = session('import_report'))
            <div class="alert alert-info">
                <div class="fw-semibold mb-1">Import summary</div>
                <div>Imported: {{ $report['imported'] ?? 0 }}, Skipped: {{ $report['skipped'] ?? 0 }}</div>
                @if(!empty($report['errors']))
                    <hr>
                    <div class="small fw-semibold mb-2">Row issues</div>
                    <ul class="mb-0">
                        @foreach($report['errors'] as $error)
                            <li>Row {{ $error['row'] }}: {{ $error['message'] }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif

        <div class="card dashboard-card mb-4">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('coachings.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" id="search" name="search" class="form-control" value="{{ $search }}" placeholder="Search by name, course, city, phone, email, description">
                    </div>
                    <div class="col-md-2">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="featured" class="form-label">Featured</label>
                        <select id="featured" name="featured" class="form-select">
                            <option value="">All</option>
                            <option value="yes" {{ $featured === 'yes' ? 'selected' : '' }}>Yes</option>
                            <option value="no" {{ $featured === 'no' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                        <a href="{{ route('coachings.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>

                <hr class="my-4">

                <form method="POST" action="{{ route('coachings.import') }}" enctype="multipart/form-data" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-md-8">
                        <label for="csv_file" class="form-label">Import Coachings CSV</label>
                        <input type="file" id="csv_file" name="csv_file" class="form-control" accept=".csv,.txt" required>
                        <div class="form-text">Columns: name,slug,phone,email,address,city,state,course_name,fees,lowest_fees,highest_fees,mode,status,description,short_description,meta_title,meta_description,website_url,google_map_link,established_year,sort_order,is_featured,is_verified,categories,exams</div>
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Import CSV</button>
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
                                <th class="py-3">Name</th>
                                <th class="py-3">Course / Taxonomy</th>
                                <th class="py-3">Contact</th>
                                <th class="py-3">Location</th>
                                <th class="py-3">Flags</th>
                                <th class="py-3">Fees</th>
                                <th class="py-3 text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($coachings as $coaching)
                                <tr>
                                    <td class="px-4">
                                        @if ($coaching->image)
                                            <img src="{{ asset($coaching->image) }}" alt="{{ $coaching->name }}" class="rounded-3 border" style="width: 64px; height: 64px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded-3 border d-inline-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">N/A</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $coaching->name }}</div>
                                        <div class="small text-muted">{{ $coaching->slug }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $coaching->course_name ?: 'N/A' }}</div>
                                        <div class="small text-muted">{{ $coaching->categories->pluck('name')->join(', ') ?: 'No category' }}</div>
                                        <div class="small text-muted">{{ $coaching->exams->pluck('name')->join(', ') ?: 'No exam' }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $coaching->phone ?: 'N/A' }}</div>
                                        <div class="small text-muted">{{ $coaching->email ?: 'N/A' }}</div>
                                    </td>
                                    <td>{{ trim(($coaching->city ?: '') . ', ' . ($coaching->state ?: ''), ', ') ?: 'N/A' }}</td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            <span class="badge {{ $coaching->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($coaching->status) }}</span>
                                            @if ($coaching->is_featured)<span class="badge text-bg-primary">Featured</span>@endif
                                            @if ($coaching->is_verified)<span class="badge text-bg-info">Verified</span>@endif
                                        </div>
                                    </td>
                                    <td>
                                        <div>{{ $coaching->lowest_fees !== null ? 'Rs. ' . number_format((float) $coaching->lowest_fees, 0) : 'N/A' }}</div>
                                        <div class="small text-muted">to {{ $coaching->highest_fees !== null ? 'Rs. ' . number_format((float) $coaching->highest_fees, 0) : 'N/A' }}</div>
                                        <div class="small text-muted">Base: {{ $coaching->fees !== null ? 'Rs. ' . number_format((float) $coaching->fees, 2) : 'N/A' }}</div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('coachings.edit', $coaching) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form method="POST" action="{{ route('coachings.destroy', $coaching) }}" onsubmit="return confirm('Are you sure you want to delete this coaching?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="text-center py-5 text-muted">No coaching records found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($coachings->hasPages())
                <div class="card-footer bg-white border-0 pt-3">{{ $coachings->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
