<x-app-layout>
    <x-slot name="header">
        <div class="hero-chip mb-3">taxonomy management</div>
        <h1 class="display-6 fw-bold mb-3">Manage exams</h1>
        <p class="mb-0 fs-5 text-white-50">Keep exam filters structured and mapped to categories for frontend listings.</p>
    </x-slot>

    <div class="container">
        @if(session('success'))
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
                <div class="row g-3 align-items-end">
                    <div class="col-lg-8">
                        <form method="GET" class="row g-3 align-items-end">
                            <div class="col-md-9">
                                <label class="form-label">Search</label>
                                <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Search exam">
                            </div>
                            <div class="col-md-3 d-flex gap-2">
                                <button class="btn btn-primary w-100" type="submit">Filter</button>
                                <a class="btn btn-outline-secondary" href="{{ route('exams.index') }}">Reset</a>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-4 text-lg-end d-flex gap-2 justify-content-lg-end flex-wrap">
                        <a href="{{ route('exams.export') }}" class="btn btn-outline-primary">Export CSV</a>
                        <a href="{{ route('exams.sample') }}" class="btn btn-outline-secondary">Sample CSV</a>
                    </div>
                </div>

                <hr class="my-4">

                <form method="POST" action="{{ route('exams.import') }}" enctype="multipart/form-data" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-md-8">
                        <label class="form-label">Import Exams CSV</label>
                        <input type="file" name="csv_file" class="form-control" accept=".csv,.txt" required>
                        <div class="form-text">Columns: name,slug,category,icon,description,status,sort_order</div>
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button class="btn btn-primary w-100" type="submit">Import CSV</button>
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
                                <th class="px-4 py-3">Exam</th>
                                <th class="py-3">Category</th>
                                <th class="py-3">Status</th>
                                <th class="py-3">Usage</th>
                                <th class="py-3 text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($exams as $exam)
                                <tr>
                                    <td class="px-4">
                                        <div class="fw-semibold">{{ $exam->name }}</div>
                                        <div class="small text-muted">{{ $exam->slug }}</div>
                                        <div class="small text-muted">{{ $exam->icon ?: 'No icon' }}</div>
                                    </td>
                                    <td>{{ optional($exam->category)->name ?: 'N/A' }}</td>
                                    <td><span class="badge {{ $exam->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($exam->status) }}</span></td>
                                    <td>{{ $exam->coachings_count }} coachings</td>
                                    <td class="text-end pe-4">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('exams.edit', $exam) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form method="POST" action="{{ route('exams.destroy', $exam) }}" onsubmit="return confirm('Delete this exam?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">No exams found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($exams->hasPages())
                <div class="card-footer bg-white border-0 pt-3">{{ $exams->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
