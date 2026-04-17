<x-app-layout>
    <x-slot name="header">
        <div class="row align-items-center g-4">
            <div class="col-lg-8 position-relative">
                <div class="hero-chip mb-3">coaching management</div>
                <h1 class="display-6 fw-bold mb-3">Edit coaching</h1>
                <p class="mb-0 fs-5 text-white-50">
                    Update the details for {{ $coaching->name }} and keep your listings accurate.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="container">
        <div class="card dashboard-card">
            <div class="card-body p-4 p-lg-5">
                <form method="POST" action="{{ route('coachings.update', $coaching) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('resources.coachings._form', ['submitLabel' => 'Update Coaching'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
