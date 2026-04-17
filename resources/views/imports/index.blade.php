<x-app-layout>
    <x-slot name="header">
        <div class="hero-chip mb-3">bulk import</div>
        <h1 class="display-6 fw-bold mb-3">Bulk Import Center</h1>
        <p class="mb-0 fs-5 text-white-50">Upload CSV files for categories, exams, and coachings from one place with row-level import feedback.</p>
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

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card dashboard-card h-100">
                    <div class="card-body p-4">
                        <div class="fw-semibold mb-2">Categories</div>
                        <p class="text-muted small mb-3">Import taxonomy groups for frontend filters.</p>
                        <form method="POST" action="{{ route('categories.import') }}" enctype="multipart/form-data" class="d-grid gap-3">
                            @csrf
                            <input type="file" name="csv_file" class="form-control" accept=".csv,.txt" required>
                            <div class="d-flex gap-2">
                                <a href="{{ route('categories.sample') }}" class="btn btn-outline-secondary">Sample CSV</a>
                                <a href="{{ route('categories.export') }}" class="btn btn-outline-primary">Export CSV</a>
                            </div>
                            <button class="btn btn-primary" type="submit">Import Categories</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card dashboard-card h-100">
                    <div class="card-body p-4">
                        <div class="fw-semibold mb-2">Exams</div>
                        <p class="text-muted small mb-3">Import exam records and map them to a category.</p>
                        <form method="POST" action="{{ route('exams.import') }}" enctype="multipart/form-data" class="d-grid gap-3">
                            @csrf
                            <input type="file" name="csv_file" class="form-control" accept=".csv,.txt" required>
                            <div class="d-flex gap-2">
                                <a href="{{ route('exams.sample') }}" class="btn btn-outline-secondary">Sample CSV</a>
                                <a href="{{ route('exams.export') }}" class="btn btn-outline-primary">Export CSV</a>
                            </div>
                            <button class="btn btn-primary" type="submit">Import Exams</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card dashboard-card h-100">
                    <div class="card-body p-4">
                        <div class="fw-semibold mb-2">Coachings</div>
                        <p class="text-muted small mb-3">Import full coaching listings with categories and exams.</p>
                        <form method="POST" action="{{ route('coachings.import') }}" enctype="multipart/form-data" class="d-grid gap-3">
                            @csrf
                            <input type="file" name="csv_file" class="form-control" accept=".csv,.txt" required>
                            <div class="d-flex gap-2">
                                <a href="{{ route('coachings.sample') }}" class="btn btn-outline-secondary">Sample CSV</a>
                                <a href="{{ route('coachings.export') }}" class="btn btn-outline-primary">Export CSV</a>
                            </div>
                            <button class="btn btn-primary" type="submit">Import Coachings</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
