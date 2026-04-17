<?php

namespace Database\Seeders;

use App\Models\College;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CollegeSeeder extends Seeder
{
    public function run()
    {
        $colleges = [
            ['name' => 'Patna Science College', 'email' => 'info@patnasciencecollege.in', 'phone' => '9134567801', 'website' => 'https://patnasciencecollege.in', 'address' => 'Ashok Rajpath, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'status' => College::STATUS_ACTIVE, 'description' => 'Popular science-focused college in Patna.', 'courses' => [['course_name' => 'B.Sc Physics', 'fees' => 18000, 'duration' => '3 Years'], ['course_name' => 'B.Sc Chemistry', 'fees' => 18500, 'duration' => '3 Years']]],
            ['name' => 'Magadh Professional College', 'email' => 'contact@magadhprofessional.in', 'phone' => '9134567802', 'website' => 'https://magadhprofessional.in', 'address' => 'Boring Road, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'status' => College::STATUS_ACTIVE, 'description' => 'Career-oriented college for commerce and management.', 'courses' => [['course_name' => 'BBA', 'fees' => 42000, 'duration' => '3 Years'], ['course_name' => 'B.Com', 'fees' => 22000, 'duration' => '3 Years']]],
            ['name' => 'Nalanda Women College Patna', 'email' => 'hello@nalandawomenpatna.in', 'phone' => '9134567803', 'website' => 'https://nalandawomenpatna.in', 'address' => 'Bailey Road, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'status' => College::STATUS_ACTIVE, 'description' => 'Women-focused higher education college.', 'courses' => [['course_name' => 'B.A English', 'fees' => 16000, 'duration' => '3 Years'], ['course_name' => 'BCA', 'fees' => 48000, 'duration' => '3 Years']]],
            ['name' => 'Patliputra Commerce Institute', 'email' => 'support@patliputracommerce.in', 'phone' => '9134567804', 'website' => 'https://patliputracommerce.in', 'address' => 'Kankarbagh, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'status' => College::STATUS_ACTIVE, 'description' => 'Commerce and accounting college in Patna.', 'courses' => [['course_name' => 'B.Com Honours', 'fees' => 24000, 'duration' => '3 Years'], ['course_name' => 'M.Com', 'fees' => 28000, 'duration' => '2 Years']]],
            ['name' => 'Bihar Technical College', 'email' => 'info@bihartechcollege.in', 'phone' => '9134567805', 'website' => 'https://bihartechcollege.in', 'address' => 'Danapur, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'status' => College::STATUS_ACTIVE, 'description' => 'Technology and computer application college.', 'courses' => [['course_name' => 'BCA', 'fees' => 52000, 'duration' => '3 Years'], ['course_name' => 'MCA', 'fees' => 70000, 'duration' => '2 Years']]],
            ['name' => 'Chanakya Law College', 'email' => 'contact@chanakyalawcollege.in', 'phone' => '9134567806', 'website' => 'https://chanakyalawcollege.in', 'address' => 'Patliputra Colony, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'status' => College::STATUS_ACTIVE, 'description' => 'Law education with practical exposure.', 'courses' => [['course_name' => 'LLB', 'fees' => 35000, 'duration' => '3 Years'], ['course_name' => 'BA LLB', 'fees' => 50000, 'duration' => '5 Years']]],
            ['name' => 'Ganga Nursing College', 'email' => 'admission@ganganursing.in', 'phone' => '9134567807', 'website' => 'https://ganganursing.in', 'address' => 'Rajendra Nagar, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'status' => College::STATUS_ACTIVE, 'description' => 'Nursing and paramedical college.', 'courses' => [['course_name' => 'B.Sc Nursing', 'fees' => 78000, 'duration' => '4 Years'], ['course_name' => 'GNM', 'fees' => 60000, 'duration' => '3 Years']]],
            ['name' => 'Patna Arts and Humanities College', 'email' => 'team@patnaartscollege.in', 'phone' => '9134567808', 'website' => 'https://patnaartscollege.in', 'address' => 'Exhibition Road, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'status' => College::STATUS_INACTIVE, 'description' => 'Arts and humanities college with traditional programs.', 'courses' => [['course_name' => 'B.A History', 'fees' => 14000, 'duration' => '3 Years'], ['course_name' => 'B.A Political Science', 'fees' => 14500, 'duration' => '3 Years']]],
            ['name' => 'Millennium Management College Patna', 'email' => 'info@millenniummanagement.in', 'phone' => '9134567809', 'website' => 'https://millenniummanagement.in', 'address' => 'Fraser Road, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'status' => College::STATUS_ACTIVE, 'description' => 'Management and business studies college.', 'courses' => [['course_name' => 'MBA', 'fees' => 95000, 'duration' => '2 Years'], ['course_name' => 'BBA', 'fees' => 46000, 'duration' => '3 Years']]],
            ['name' => 'Patna Education College', 'email' => 'desk@patnaeducationcollege.in', 'phone' => '9134567810', 'website' => 'https://patnaeducationcollege.in', 'address' => 'Buddha Colony, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'status' => College::STATUS_INACTIVE, 'description' => 'Teacher training and education programs in Patna.', 'courses' => [['course_name' => 'B.Ed', 'fees' => 40000, 'duration' => '2 Years'], ['course_name' => 'D.El.Ed', 'fees' => 30000, 'duration' => '2 Years']]],
        ];

        foreach ($colleges as $data) {
            $courses = $data['courses'];
            unset($data['courses']);

            $college = College::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                array_merge($data, [
                    'slug' => Str::slug($data['name']),
                    'image' => 'images/campuskhojo-logo.jpg',
                    'logo' => 'images/campuskhojo-logo.jpg',
                ])
            );

            $college->courses()->delete();
            $college->courses()->createMany($courses);
        }
    }
}
