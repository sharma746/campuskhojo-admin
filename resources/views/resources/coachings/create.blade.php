<x-app-layout>
    <x-slot name="header">
        <div class="row align-items-center g-4">
            <div class="col-lg-8 position-relative">
                <div class="hero-chip mb-3">coaching management</div>
                <h1 class="display-6 fw-bold mb-3">Add new coaching</h1>
                <p class="mb-0 fs-5 text-white-50">
                    Create a fresh coaching entry with contact details, image, and status.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="container">
        <div class="card dashboard-card">
            <div class="card-body p-4 p-lg-5">
                <form method="POST" action="{{ route('coachings.store') }}" enctype="multipart/form-data">
                    @csrf
                    @include('resources.coachings._form', ['submitLabel' => 'Save Coaching'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
