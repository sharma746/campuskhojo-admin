<?php

namespace Database\Seeders;

use App\Models\Coaching;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CoachingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $coachings = [
            [
                'name' => 'Patna Career Point',
                'phone' => '9123456701',
                'email' => 'info@patnacareerpoint.in',
                'address' => 'Boring Road, Patna',
                'city' => 'Patna',
                'state' => 'Bihar',
                'course_name' => 'IIT-JEE',
                'fees' => 45000,
                'status' => Coaching::STATUS_ACTIVE,
                'description' => 'Focused coaching for engineering entrance aspirants in central Patna.',
            ],
            [
                'name' => 'Scholars Academy Patna',
                'phone' => '9123456702',
                'email' => 'contact@scholarsacademypatna.in',
                'address' => 'Kankarbagh Main Road, Patna',
                'city' => 'Patna',
                'state' => 'Bihar',
                'course_name' => 'NEET',
                'fees' => 52000,
                'status' => Coaching::STATUS_ACTIVE,
                'description' => 'Medical entrance coaching with test series and doubt support.',
            ],
            [
                'name' => 'Magadh Commerce Classes',
                'phone' => '9123456703',
                'email' => 'support@magadhcommerce.in',
                'address' => 'Rajendra Nagar, Patna',
                'city' => 'Patna',
                'state' => 'Bihar',
                'course_name' => 'Commerce Foundation',
                'fees' => 28000,
                'status' => Coaching::STATUS_ACTIVE,
                'description' => 'Commerce coaching for board and foundation level preparation.',
            ],
            [
                'name' => 'Chanakya Civil Hub',
                'phone' => '9123456704',
                'email' => 'hello@chanakyacivilhub.in',
                'address' => 'Patliputra Colony, Patna',
                'city' => 'Patna',
                'state' => 'Bihar',
                'course_name' => 'UPSC / BPSC',
                'fees' => 60000,
                'status' => Coaching::STATUS_ACTIVE,
                'description' => 'Civil services preparation with classroom and interview guidance.',
            ],
            [
                'name' => 'Super 30 Test Prep Patna',
                'phone' => '9123456705',
                'email' => 'desk@super30testprep.in',
                'address' => 'Bailey Road, Patna',
                'city' => 'Patna',
                'state' => 'Bihar',
                'course_name' => 'JEE Main + Advanced',
                'fees' => 70000,
                'status' => Coaching::STATUS_ACTIVE,
                'description' => 'Advanced engineering prep batches with mentoring and weekly analytics.',
            ],
            [
                'name' => 'Ganga Valley Bankers Academy',
                'phone' => '9123456706',
                'email' => 'admissions@gangavalleybankers.in',
                'address' => 'Fraser Road, Patna',
                'city' => 'Patna',
                'state' => 'Bihar',
                'course_name' => 'Bank PO / SSC',
                'fees' => 22000,
                'status' => Coaching::STATUS_ACTIVE,
                'description' => 'Competitive exam coaching with practice papers and speed sessions.',
            ],
            [
                'name' => 'Nalanda Defence Academy',
                'phone' => '9123456707',
                'email' => 'join@nalandadefence.in',
                'address' => 'Ashok Rajpath, Patna',
                'city' => 'Patna',
                'state' => 'Bihar',
                'course_name' => 'NDA / CDS',
                'fees' => 32000,
                'status' => Coaching::STATUS_INACTIVE,
                'description' => 'Defence entrance prep with written exam and SSB orientation.',
            ],
            [
                'name' => 'Patna Digital Skills Institute',
                'phone' => '9123456708',
                'email' => 'team@patnadigitalskills.in',
                'address' => 'Exhibition Road, Patna',
                'city' => 'Patna',
                'state' => 'Bihar',
                'course_name' => 'Digital Marketing',
                'fees' => 18000,
                'status' => Coaching::STATUS_ACTIVE,
                'description' => 'Skill-based coaching for digital marketing and practical tools.',
            ],
            [
                'name' => 'Bihar Law Entrance Forum',
                'phone' => '9123456709',
                'email' => 'info@biharlawforum.in',
                'address' => 'Buddha Colony, Patna',
                'city' => 'Patna',
                'state' => 'Bihar',
                'course_name' => 'CLAT',
                'fees' => 35000,
                'status' => Coaching::STATUS_ACTIVE,
                'description' => 'Law entrance coaching with legal aptitude and mock interview support.',
            ],
            [
                'name' => 'Patliputra Foundation Classes',
                'phone' => '9123456710',
                'email' => 'contact@patliputrafoundation.in',
                'address' => 'Danapur, Patna',
                'city' => 'Patna',
                'state' => 'Bihar',
                'course_name' => 'Class 11-12 Science',
                'fees' => 26000,
                'status' => Coaching::STATUS_INACTIVE,
                'description' => 'Board-focused science coaching with concept revision and assignments.',
            ],
        ];

        foreach ($coachings as $index => $data) {
            Coaching::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                array_merge($data, [
                    'slug' => Str::slug($data['name']),
                    'image' => 'images/campuskhojo-logo.jpg',
                ])
            );
        }
    }
}
