<x-app-layout>
    <x-slot name="header">
        <div class="row align-items-center g-4">
            <div class="col-lg-8 position-relative">
                <div class="hero-chip mb-3">review management</div>
                <h1 class="display-6 fw-bold mb-3">Edit review</h1>
                <p class="mb-0 fs-5 text-white-50">Update student feedback, rating, and linked listing details.</p>
            </div>
        </div>
    </x-slot>

    <div class="container">
        <div class="card dashboard-card">
            <div class="card-body p-4 p-lg-5">
                <form method="POST" action="{{ route('reviews.update', $review) }}">
                    @csrf
                    @method('PUT')
                    @include('reviews._form', ['submitLabel' => 'Update Review'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
