<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Coaching;
use App\Models\College;
use App\Models\Exam;
use App\Models\Lead;
use App\Models\School;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalCoachings = Coaching::count();
        $activeCoachings = Coaching::where('status', Coaching::STATUS_ACTIVE)->count();
        $inactiveCoachings = Coaching::where('status', Coaching::STATUS_INACTIVE)->count();
        $featuredCoachings = Coaching::where('is_featured', true)->count();
        $verifiedCoachings = Coaching::where('is_verified', true)->count();
        $recentCoachings = Coaching::with(['categories:id,name', 'exams:id,name'])->latest()->take(5)->get();
        $totalCategories = Category::count();
        $totalExams = Exam::count();
        $totalColleges = College::count();
        $totalLeads = Lead::count();
        $totalSchools = School::count();
        $newLeads = Lead::where('status', Lead::STATUS_NEW)->count();
        $qualifiedLeads = Lead::where('status', Lead::STATUS_QUALIFIED)->count();
        $recentLeads = Lead::latest()->take(5)->get();
        $activeColleges = College::where('status', College::STATUS_ACTIVE)->count();
        $inactiveColleges = College::where('status', College::STATUS_INACTIVE)->count();
        $activeSchools = School::where('status', School::STATUS_ACTIVE)->count();
        $inactiveSchools = School::where('status', School::STATUS_INACTIVE)->count();
        $recentColleges = College::latest()->take(6)->get();
        $recentSchools = School::latest()->take(4)->get();

        return view('dashboard', compact(
            'totalCoachings',
            'activeCoachings',
            'inactiveCoachings',
            'featuredCoachings',
            'verifiedCoachings',
            'recentCoachings',
            'totalCategories',
            'totalExams',
            'totalColleges',
            'totalLeads',
            'totalSchools',
            'newLeads',
            'qualifiedLeads',
            'recentLeads',
            'activeColleges',
            'inactiveColleges',
            'activeSchools',
            'inactiveSchools',
            'recentColleges',
            'recentSchools'
        ));
    }
}
