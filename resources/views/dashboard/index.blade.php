<x-app-layout title="Dashboard | CampusKhojo Admin">
    <x-slot name="header">
        <div class="row align-items-center g-4">
            <div class="col-xl-8 position-relative">
                <div class="hero-chip mb-3">CampusKhojo Admin</div>
                <h1 class="display-5 fw-bold mb-3">Directory operations dashboard</h1>
                <p class="mb-0 fs-5 text-white-50">Monitor listings, taxonomy, and lead movement from one cleaner workspace built for the new dynamic frontend.</p>
            </div>
            <div class="col-xl-4 position-relative">
                <div class="card border-0 rounded-4 shadow-lg bg-white bg-opacity-10 text-white">
                    <div class="card-body p-4">
                        <div class="text-uppercase small fw-semibold text-warning mb-2">Signed In</div>
                        <div class="h4 fw-bold mb-1">{{ Auth::user()->name }}</div>
                        <div class="text-white-50 mb-3">{{ Auth::user()->email }}</div>
                        <div class="small text-white-50">Updated for {{ now()->format('d M Y') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="container">
        <div class="admin-overview p-4 p-lg-5 mb-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
                <div>
                    <div class="dashboard-section-title mb-2">Operational Summary</div>
                    <h2 class="h2 fw-bold mb-1">Today at a glance</h2>
                    <p class="text-muted mb-0">A tighter view of listings, filters, and lead operations.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('coachings.create') }}" class="btn btn-primary">Add Coaching</a>
                    <a href="{{ route('categories.create') }}" class="btn btn-outline-primary">Add Category</a>
                    <a href="{{ route('exams.create') }}" class="btn btn-outline-primary">Add Exam</a>
                    <a href="{{ route('colleges.create') }}" class="btn btn-outline-primary">Add College</a>
                    <a href="{{ route('leads.create') }}" class="btn btn-outline-primary">Add Lead</a>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6 col-xl-3"><div class="overview-metric h-100"><div class="overview-metric-label">Coaching</div><div class="overview-metric-value">{{ $totalCoachings }}</div><div class="overview-metric-note">{{ $activeCoachings }} active, {{ $featuredCoachings }} featured, {{ $verifiedCoachings }} verified</div></div></div>
                <div class="col-md-6 col-xl-3"><div class="overview-metric h-100"><div class="overview-metric-label">Taxonomy</div><div class="overview-metric-value">{{ $totalCategories + $totalExams }}</div><div class="overview-metric-note">{{ $totalCategories }} categories and {{ $totalExams }} exams</div></div></div>
                <div class="col-md-6 col-xl-3"><div class="overview-metric h-100"><div class="overview-metric-label">Colleges</div><div class="overview-metric-value">{{ $totalColleges }}</div><div class="overview-metric-note">{{ $activeColleges }} active and {{ $inactiveColleges }} inactive listings</div></div></div>
                <div class="col-md-6 col-xl-3"><div class="overview-metric h-100"><div class="overview-metric-label">Leads</div><div class="overview-metric-value">{{ $totalLeads }}</div><div class="overview-metric-note">{{ $newLeads }} new and {{ $qualifiedLeads }} qualified enquiries</div></div></div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="admin-section-card p-4 p-lg-5 h-100">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                        <div>
                            <div class="dashboard-section-title mb-2">Coaching Pipeline</div>
                            <h2 class="h3 fw-bold mb-1">New listed coaching</h2>
                            <p class="text-muted mb-0">Recently added coaching records with new taxonomy support.</p>
                        </div>
                        <a href="{{ route('coachings.index') }}" class="btn btn-outline-primary">Manage Coachings</a>
                    </div>
                    <div class="section-divider"></div>
                    @forelse ($recentCoachings as $coaching)
                        <div class="compact-row">
                            <div>
                                <div class="fw-semibold">{{ $coaching->name }}</div>
                                <div class="small text-muted">{{ $coaching->exams->pluck('name')->join(', ') ?: ($coaching->course_name ?: 'Exam not added') }}</div>
                                <div class="small text-muted">{{ $coaching->categories->pluck('name')->join(', ') ?: 'Category not linked' }}</div>
                            </div>
                            <div class="text-end">
                                <div class="small fw-semibold {{ $coaching->status === 'active' ? 'text-success' : 'text-muted' }}">{{ ucfirst($coaching->status) }}</div>
                                <a href="{{ route('coachings.edit', $coaching) }}" class="small text-decoration-none">Edit</a>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted">No coaching records available yet.</div>
                    @endforelse
                </div>
            </div>

            <div class="col-xl-4">
                <div class="admin-section-card p-4 p-lg-5 h-100">
                    <div class="dashboard-section-title mb-2">Taxonomy Access</div>
                    <h2 class="h3 fw-bold mb-1">Filter modules</h2>
                    <p class="text-muted mb-4">Manage homepage and listing structure from these modules.</p>
                    <div class="d-grid gap-3">
                        <a href="{{ route('categories.index') }}" class="quick-link-tile"><div class="fw-semibold mb-1">Category Management</div><div class="small text-muted">Control broad coaching groups used across homepage and listing filters.</div></a>
                        <a href="{{ route('exams.index') }}" class="quick-link-tile"><div class="fw-semibold mb-1">Exam Management</div><div class="small text-muted">Create exam filters and map them to categories and coaching listings.</div></a>
                        <a href="{{ route('reviews.index') }}" class="quick-link-tile"><div class="fw-semibold mb-1">Review Management</div><div class="small text-muted">Moderate student feedback and keep ratings data clean.</div></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
