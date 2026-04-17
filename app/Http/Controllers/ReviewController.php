<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Http\Requests\UpdateReviewRequest;
use App\Models\Coaching;
use App\Models\College;
use App\Models\Review;
use App\Models\School;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = trim((string) $request->input('status', ''));

        $reviews = Review::query()
            ->with(['coaching.categories:id,name', 'coaching.exams:id,name', 'college:id,name', 'school:id,name'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($innerQuery) use ($search) {
                    $innerQuery->where('student_name', 'like', '%' . $search . '%')
                        ->orWhere('student_email', 'like', '%' . $search . '%')
                        ->orWhere('student_phone', 'like', '%' . $search . '%')
                        ->orWhere('review', 'like', '%' . $search . '%')
                        ->orWhere('title', 'like', '%' . $search . '%')
                        ->orWhere('source', 'like', '%' . $search . '%');
                });
            })
            ->when(in_array($status, [Review::STATUS_PENDING, Review::STATUS_APPROVED, Review::STATUS_REJECTED], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('reviews.index', compact('reviews', 'search', 'status'));
    }

    public function create(): View
    {
        return view('reviews.create', $this->formData(new Review()));
    }

    public function store(StoreReviewRequest $request): RedirectResponse
    {
        Review::create($request->validated());
        return redirect()->route('reviews.index')->with('success', 'Review created successfully.');
    }

    public function edit(Review $review): View
    {
        return view('reviews.edit', $this->formData($review));
    }

    public function update(UpdateReviewRequest $request, Review $review): RedirectResponse
    {
        $review->update($request->validated());
        return redirect()->route('reviews.index')->with('success', 'Review updated successfully.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();
        return redirect()->route('reviews.index')->with('success', 'Review deleted successfully.');
    }

    private function formData(Review $review): array
    {
        return [
            'review' => $review,
            'coachings' => Coaching::with(['categories:id,name', 'exams:id,name'])->orderBy('name')->get(['id', 'name']),
            'colleges' => College::orderBy('name')->get(['id', 'name']),
            'schools' => School::orderBy('name')->get(['id', 'name']),
        ];
    }
}
