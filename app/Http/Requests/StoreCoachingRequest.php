<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Models\Coaching;
use App\Models\Exam;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCoachingRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'course_name' => ['nullable', 'string', 'max:255'],
            'fees' => ['nullable', 'numeric', 'min:0'],
            'lowest_fees' => ['nullable', 'numeric', 'min:0'],
            'highest_fees' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in([Coaching::STATUS_ACTIVE, Coaching::STATUS_INACTIVE])],
            'mode' => ['nullable', Rule::in(['offline', 'online', 'hybrid'])],
            'description' => ['nullable', 'string'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'google_map_link' => ['nullable', 'url', 'max:255'],
            'established_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'avg_rating' => ['nullable', 'numeric', 'between:0,5'],
            'review_count' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
            'is_verified' => ['nullable', 'boolean'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'brochure' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', Rule::exists('categories', 'id')],
            'exam_ids' => ['nullable', 'array'],
            'exam_ids.*' => ['integer', Rule::exists('exams', 'id')],
        ];
    }
}
