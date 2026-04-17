<?php

namespace Database\Seeders;

use App\Models\Coaching;
use App\Models\College;
use App\Models\Lead;
use App\Models\School;
use Illuminate\Database\Seeder;

class LeadSeeder extends Seeder
{
    public function run()
    {
        $coachings = Coaching::orderBy('id')->take(3)->get();
        $colleges = College::orderBy('id')->take(3)->get();
        $schools = School::orderBy('id')->take(3)->get();

        $leads = [
            ['name' => 'Aman Kumar', 'email' => 'aman.kumar@example.com', 'phone' => '9156789001', 'city' => 'Patna', 'state' => 'Bihar', 'course_interest' => 'IIT-JEE', 'source' => 'Website Form', 'status' => Lead::STATUS_NEW, 'message' => 'Need details about weekend batches.', 'assigned_to' => 'Admin Team', 'notes' => 'Follow up tomorrow morning.', 'coaching_id' => optional($coachings->get(0))->id, 'college_id' => null, 'school_id' => null],
            ['name' => 'Pooja Singh', 'email' => 'pooja.singh@example.com', 'phone' => '9156789002', 'city' => 'Patna', 'state' => 'Bihar', 'course_interest' => 'BBA', 'source' => 'Google Ads', 'status' => Lead::STATUS_CONTACTED, 'message' => 'Looking for management college options.', 'assigned_to' => 'Rahul', 'notes' => 'Shared brochure on WhatsApp.', 'coaching_id' => null, 'college_id' => optional($colleges->get(1))->id, 'school_id' => null],
            ['name' => 'Ritika Jha', 'email' => 'ritika.jha@example.com', 'phone' => '9156789003', 'city' => 'Patna', 'state' => 'Bihar', 'course_interest' => 'CBSE School Admission', 'source' => 'Facebook', 'status' => Lead::STATUS_NEW, 'message' => 'Interested in admission for class 8.', 'assigned_to' => 'Admin Team', 'notes' => 'Parent asked for fee details.', 'coaching_id' => null, 'college_id' => null, 'school_id' => optional($schools->get(0))->id],
            ['name' => 'Nitesh Raj', 'email' => 'nitesh.raj@example.com', 'phone' => '9156789004', 'city' => 'Patna', 'state' => 'Bihar', 'course_interest' => 'UPSC / BPSC', 'source' => 'Referral', 'status' => Lead::STATUS_QUALIFIED, 'message' => 'Needs civil services coaching comparison.', 'assigned_to' => 'Support Desk', 'notes' => 'Serious lead, ready for counseling call.', 'coaching_id' => optional($coachings->get(1))->id, 'college_id' => null, 'school_id' => null],
            ['name' => 'Shreya Verma', 'email' => 'shreya.verma@example.com', 'phone' => '9156789005', 'city' => 'Patna', 'state' => 'Bihar', 'course_interest' => 'BCA', 'source' => 'Instagram', 'status' => Lead::STATUS_NEW, 'message' => 'Asked about BCA colleges in Patna.', 'assigned_to' => 'Admin Team', 'notes' => 'Requested callback after 4 PM.', 'coaching_id' => null, 'college_id' => optional($colleges->get(2))->id, 'school_id' => null],
            ['name' => 'Vikash Anand', 'email' => 'vikash.anand@example.com', 'phone' => '9156789006', 'city' => 'Patna', 'state' => 'Bihar', 'course_interest' => 'General Inquiry', 'source' => 'Direct Call', 'status' => Lead::STATUS_CLOSED, 'message' => 'Wanted a list of private colleges.', 'assigned_to' => 'Rahul', 'notes' => 'Inquiry closed after info shared.', 'coaching_id' => null, 'college_id' => null, 'school_id' => null],
            ['name' => 'Neha Sinha', 'email' => 'neha.sinha@example.com', 'phone' => '9156789007', 'city' => 'Patna', 'state' => 'Bihar', 'course_interest' => 'B.Ed', 'source' => 'Website Form', 'status' => Lead::STATUS_CONTACTED, 'message' => 'Searching for education colleges.', 'assigned_to' => 'Counselor Team', 'notes' => 'Interested in Patna-based college only.', 'coaching_id' => null, 'college_id' => optional($colleges->get(0))->id, 'school_id' => null],
            ['name' => 'Arpit Mishra', 'email' => 'arpit.mishra@example.com', 'phone' => '9156789008', 'city' => 'Patna', 'state' => 'Bihar', 'course_interest' => 'CLAT', 'source' => 'Organic Search', 'status' => Lead::STATUS_NEW, 'message' => 'Needs coaching details and fee structure.', 'assigned_to' => 'Admin Team', 'notes' => 'Send details via email.', 'coaching_id' => optional($coachings->get(2))->id, 'college_id' => null, 'school_id' => null],
            ['name' => 'Komal Priya', 'email' => 'komal.priya@example.com', 'phone' => '9156789009', 'city' => 'Patna', 'state' => 'Bihar', 'course_interest' => 'ICSE School Admission', 'source' => 'Offline Event', 'status' => Lead::STATUS_QUALIFIED, 'message' => 'Looking for school options for class 5.', 'assigned_to' => 'Events Team', 'notes' => 'Very interested, asked for school visit.', 'coaching_id' => null, 'college_id' => null, 'school_id' => optional($schools->get(1))->id],
            ['name' => 'Rohan Pratap', 'email' => 'rohan.pratap@example.com', 'phone' => '9156789010', 'city' => 'Patna', 'state' => 'Bihar', 'course_interest' => 'MBA', 'source' => 'Google Ads', 'status' => Lead::STATUS_CONTACTED, 'message' => 'Interested in MBA colleges with placement support.', 'assigned_to' => 'Rahul', 'notes' => 'Need to share fee and admission timeline.', 'coaching_id' => null, 'college_id' => optional($colleges->get(1))->id, 'school_id' => null],
        ];

        foreach ($leads as $lead) {
            Lead::create($lead);
        }
    }
}
