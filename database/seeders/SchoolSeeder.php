<?php

namespace Database\Seeders;

use App\Models\School;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SchoolSeeder extends Seeder
{
    public function run()
    {
        $schools = [
            ['name' => 'Patna Public School', 'email' => 'info@patnapublicschool.in', 'phone' => '9145678901', 'website' => 'https://patnapublicschool.in', 'address' => 'Boring Road, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'board' => 'CBSE', 'medium' => 'English', 'school_type' => 'Private', 'status' => School::STATUS_ACTIVE, 'description' => 'Well-known private school in Patna.'],
            ['name' => 'Ganga Valley School', 'email' => 'contact@gangavalleyschool.in', 'phone' => '9145678902', 'website' => 'https://gangavalleyschool.in', 'address' => 'Kankarbagh, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'board' => 'CBSE', 'medium' => 'English', 'school_type' => 'Private', 'status' => School::STATUS_ACTIVE, 'description' => 'Modern school with strong academic support.'],
            ['name' => 'Nalanda Kids Academy', 'email' => 'hello@nalandakidsacademy.in', 'phone' => '9145678903', 'website' => 'https://nalandakidsacademy.in', 'address' => 'Rajendra Nagar, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'board' => 'ICSE', 'medium' => 'English', 'school_type' => 'Private', 'status' => School::STATUS_ACTIVE, 'description' => 'Early and middle school education with activity-based learning.'],
            ['name' => 'Patliputra Senior Secondary School', 'email' => 'admission@patliputraschool.in', 'phone' => '9145678904', 'website' => 'https://patliputraschool.in', 'address' => 'Bailey Road, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'board' => 'CBSE', 'medium' => 'English', 'school_type' => 'Private', 'status' => School::STATUS_ACTIVE, 'description' => 'Senior secondary school focused on science and commerce streams.'],
            ['name' => 'Bihar Model High School', 'email' => 'info@biharmodelschool.in', 'phone' => '9145678905', 'website' => 'https://biharmodelschool.in', 'address' => 'Danapur, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'board' => 'BSEB', 'medium' => 'Hindi', 'school_type' => 'Government', 'status' => School::STATUS_ACTIVE, 'description' => 'Government-backed model school in Patna district.'],
            ['name' => 'Cambridge World School Patna', 'email' => 'team@cambridgeworldpatna.in', 'phone' => '9145678906', 'website' => 'https://cambridgeworldpatna.in', 'address' => 'Patliputra Colony, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'board' => 'CBSE', 'medium' => 'English', 'school_type' => 'Private', 'status' => School::STATUS_ACTIVE, 'description' => 'International-style schooling with digital learning support.'],
            ['name' => 'Riverdale School Patna', 'email' => 'support@riverdaleschoolpatna.in', 'phone' => '9145678907', 'website' => 'https://riverdaleschoolpatna.in', 'address' => 'Fraser Road, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'board' => 'ICSE', 'medium' => 'English', 'school_type' => 'Private', 'status' => School::STATUS_ACTIVE, 'description' => 'School focused on balanced academics and extracurriculars.'],
            ['name' => 'Patna Central School', 'email' => 'desk@patnacentralschool.in', 'phone' => '9145678908', 'website' => 'https://patnacentralschool.in', 'address' => 'Exhibition Road, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'board' => 'CBSE', 'medium' => 'English', 'school_type' => 'Private', 'status' => School::STATUS_INACTIVE, 'description' => 'Urban school with smart-class support and modern campus.'],
            ['name' => 'Buddha Heritage School', 'email' => 'contact@buddhaheritageschool.in', 'phone' => '9145678909', 'website' => 'https://buddhaheritageschool.in', 'address' => 'Buddha Colony, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'board' => 'CBSE', 'medium' => 'English', 'school_type' => 'Private', 'status' => School::STATUS_ACTIVE, 'description' => 'School offering strong foundational and secondary education.'],
            ['name' => 'Patna City Girls School', 'email' => 'info@patnacitygirlsschool.in', 'phone' => '9145678910', 'website' => 'https://patnacitygirlsschool.in', 'address' => 'Patna City, Patna', 'city' => 'Patna', 'state' => 'Bihar', 'board' => 'BSEB', 'medium' => 'Hindi', 'school_type' => 'Government', 'status' => School::STATUS_INACTIVE, 'description' => 'Girls school focused on accessible quality education.'],
        ];

        foreach ($schools as $data) {
            School::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                array_merge($data, [
                    'slug' => Str::slug($data['name']),
                    'image' => 'images/campuskhojo-logo.jpg',
                    'logo' => 'images/campuskhojo-logo.jpg',
                ])
            );
        }
    }
}
