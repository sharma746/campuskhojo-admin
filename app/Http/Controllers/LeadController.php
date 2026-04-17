<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Http\Requests\UpdateLeadRequest;
use App\Models\Category;
use App\Models\Coaching;
use App\Models\College;
use App\Models\Exam;
use App\Models\Lead;
use App\Models\School;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = trim((string) $request->input('status', ''));

        $leads = Lead::query()
            ->with(['coaching:id,name', 'college:id,name', 'school:id,name', 'category:id,name', 'exam:id,name'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($innerQuery) use ($search) {
                    $innerQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%')
                        ->orWhere('city', 'like', '%' . $search . '%')
                        ->orWhere('state', 'like', '%' . $search . '%')
                        ->orWhere('course_interest', 'like', '%' . $search . '%')
                        ->orWhere('source', 'like', '%' . $search . '%');
                });
            })
            ->when(in_array($status, [Lead::STATUS_NEW, Lead::STATUS_CONTACTED, Lead::STATUS_QUALIFIED, Lead::STATUS_CLOSED], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('leads.index', compact('leads', 'search', 'status'));
    }

    public function create(): View
    {
        return view('leads.create', $this->formData(new Lead()));
    }

    public function store(StoreLeadRequest $request): RedirectResponse
    {
        Lead::create($request->validated());
        return redirect()->route('leads.index')->with('success', 'Lead created successfully.');
    }

    public function edit(Lead $lead): View
    {
        return view('leads.edit', $this->formData($lead));
    }

    public function update(UpdateLeadRequest $request, Lead $lead): RedirectResponse
    {
        $lead->update($request->validated());
        return redirect()->route('leads.index')->with('success', 'Lead updated successfully.');
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $lead->delete();
        return redirect()->route('leads.index')->with('success', 'Lead deleted successfully.');
    }

    private function formData(Lead $lead): array
    {
        return [
            'lead' => $lead,
            'coachings' => Coaching::orderBy('name')->get(['id', 'name']),
            'colleges' => College::orderBy('name')->get(['id', 'name']),
            'schools' => School::orderBy('name')->get(['id', 'name']),
            'categories' => Category::orderBy('sort_order')->orderBy('name')->get(['id', 'name']),
            'exams' => Exam::with('category:id,name')->orderBy('sort_order')->orderBy('name')->get(['id', 'category_id', 'name']),
        ];
    }
}
