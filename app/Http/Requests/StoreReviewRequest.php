<?php

namespace App\Http\Requests;

use App\Models\Review;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReviewRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'student_name' => ['required', 'string', 'max:255'],
            'student_email' => ['nullable', 'email', 'max:255'],
            'student_phone' => ['nullable', 'string', 'max:20'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'review' => ['required', 'string'],
            'title' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in([Review::STATUS_PENDING, Review::STATUS_APPROVED, Review::STATUS_REJECTED])],
            'coaching_id' => ['nullable', 'integer', 'exists:coaching,id'],
            'college_id' => ['nullable', 'integer', 'exists:college,id'],
            'school_id' => ['nullable', 'integer', 'exists:school,id'],
            'source' => ['nullable', 'string', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
            'approved_at' => ['nullable', 'date'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $linkedCount = collect([$this->input('coaching_id'), $this->input('college_id'), $this->input('school_id')])
                ->filter(function ($value) {
                    return !is_null($value) && $value !== '';
                })
                ->count();

            if ($linkedCount !== 1) {
                $validator->errors()->add('linked_entity', 'Please select exactly one linked item: coaching, college, or school.');
            }
        });
    }
}
