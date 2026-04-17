<div class="sidebar-shell d-flex flex-column h-100">
    <div class="sidebar-brand px-3 px-lg-4 py-4 border-bottom border-light border-opacity-10">
        <a class="d-flex align-items-center gap-3 text-decoration-none text-white" href="{{ route('dashboard') }}">
            <img src="{{ asset('images/campuskhojo-logo.jpg') }}" alt="campuskhojo logo" width="46" height="46" class="rounded-3 shadow-sm">
            <div>
                <div class="fw-bold fs-5">campuskhojo</div>
                <div class="small text-white-50">Admin Panel</div>
            </div>
        </a>
    </div>

    <div class="px-3 px-lg-4 py-4">
        <div class="sidebar-section-title">Main Menu</div>
        <nav class="nav flex-column gap-2">
            <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span class="sidebar-icon">D</span><span>Dashboard</span></a>
            <a class="sidebar-link {{ request()->routeIs('coachings.*') ? 'active' : '' }}" href="{{ route('coachings.index') }}"><span class="sidebar-icon">C</span><span>Coaching</span></a>
            <a class="sidebar-link {{ request()->routeIs('imports.*') ? 'active' : '' }}" href="{{ route('imports.index') }}"><span class="sidebar-icon">I</span><span>Bulk Import</span></a>
            <a class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}"><span class="sidebar-icon">G</span><span>Category</span></a>
            <a class="sidebar-link {{ request()->routeIs('exams.*') ? 'active' : '' }}" href="{{ route('exams.index') }}"><span class="sidebar-icon">X</span><span>Exam</span></a>
            <a class="sidebar-link {{ request()->routeIs('colleges.*') ? 'active' : '' }}" href="{{ route('colleges.index') }}"><span class="sidebar-icon">L</span><span>College</span></a>
            <a class="sidebar-link {{ request()->routeIs('schools.*') ? 'active' : '' }}" href="{{ route('schools.index') }}"><span class="sidebar-icon">S</span><span>School</span></a>
            <a class="sidebar-link {{ request()->routeIs('leads.*') ? 'active' : '' }}" href="{{ route('leads.index') }}"><span class="sidebar-icon">E</span><span>Lead</span></a>
            <a class="sidebar-link {{ request()->routeIs('reviews.*') ? 'active' : '' }}" href="{{ route('reviews.index') }}"><span class="sidebar-icon">R</span><span>Review</span></a>
        </nav>
    </div>

    <div class="mt-auto px-3 px-lg-4 py-4 border-top border-light border-opacity-10">
        <div class="small text-white-50 mb-1">Logged in as</div>
        <div class="fw-semibold text-white">{{ Auth::user()->name }}</div>
        <div class="small text-white-50 mb-3">{{ Auth::user()->email }}</div>
        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="btn btn-warning w-100 fw-semibold">Log Out</button></form>
    </div>
</div>
