<?php

namespace Database\Seeders;

use App\Models\Coaching;
use App\Models\College;
use App\Models\Review;
use App\Models\School;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run()
    {
        $coachings = Coaching::orderBy('id')->take(4)->get();
        $colleges = College::orderBy('id')->take(3)->get();
        $schools = School::orderBy('id')->take(3)->get();

        $reviews = [
            ['student_name' => 'Aman Kumar', 'student_email' => 'aman.review@example.com', 'student_phone' => '9156789001', 'rating' => 5, 'review' => 'Excellent faculty support and regular test practice helped a lot.', 'status' => Review::STATUS_APPROVED, 'coaching_id' => optional($coachings->get(0))->id],
            ['student_name' => 'Neha Sinha', 'student_email' => 'neha.review@example.com', 'student_phone' => '9156789002', 'rating' => 4, 'review' => 'Good environment and useful doubt sessions for BPSC preparation.', 'status' => Review::STATUS_PENDING, 'coaching_id' => optional($coachings->get(1))->id],
            ['student_name' => 'Rahul Verma', 'student_email' => 'rahul.review@example.com', 'student_phone' => '9156789003', 'rating' => 3, 'review' => 'Batch timing was fine but study material can improve.', 'status' => Review::STATUS_REJECTED, 'coaching_id' => optional($coachings->get(2))->id],
            ['student_name' => 'Pooja Singh', 'student_email' => 'pooja.review@example.com', 'student_phone' => '9156789004', 'rating' => 5, 'review' => 'Mock tests and mentor guidance were really strong.', 'status' => Review::STATUS_APPROVED, 'coaching_id' => optional($coachings->get(3))->id],
            ['student_name' => 'Saurabh Raj', 'student_email' => 'saurabh.review@example.com', 'student_phone' => '9156789005', 'rating' => 4, 'review' => 'College campus feels supportive and admission process was smooth.', 'status' => Review::STATUS_APPROVED, 'college_id' => optional($colleges->get(0))->id],
            ['student_name' => 'Nikita Kumari', 'student_email' => 'nikita.review@example.com', 'student_phone' => '9156789006', 'rating' => 5, 'review' => 'Course structure and staff behaviour both were impressive.', 'status' => Review::STATUS_PENDING, 'college_id' => optional($colleges->get(1))->id],
            ['student_name' => 'Aditya Prakash', 'student_email' => 'aditya.review@example.com', 'student_phone' => '9156789007', 'rating' => 4, 'review' => 'Labs and faculty response were good overall.', 'status' => Review::STATUS_APPROVED, 'college_id' => optional($colleges->get(2))->id],
            ['student_name' => 'Riya Sharma', 'student_email' => 'riya.review@example.com', 'student_phone' => '9156789008', 'rating' => 5, 'review' => 'Teachers are caring and communication with parents is strong.', 'status' => Review::STATUS_APPROVED, 'school_id' => optional($schools->get(0))->id],
            ['student_name' => 'Karan Gupta', 'student_email' => 'karan.review@example.com', 'student_phone' => '9156789009', 'rating' => 4, 'review' => 'School discipline and classroom quality are good.', 'status' => Review::STATUS_PENDING, 'school_id' => optional($schools->get(1))->id],
            ['student_name' => 'Sana Fatima', 'student_email' => 'sana.review@example.com', 'student_phone' => '9156789010', 'rating' => 5, 'review' => 'Activities, academics, and support system are all balanced well.', 'status' => Review::STATUS_APPROVED, 'school_id' => optional($schools->get(2))->id],
        ];

        foreach ($reviews as $review) {
            Review::create($review);
        }
    }
}
