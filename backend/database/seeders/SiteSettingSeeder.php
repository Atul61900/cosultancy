<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'EDUCITY',
                'short_name' => 'EduCity',
                'tagline' => 'International Education Pvt. Ltd.',
                'description' => 'Educity International Education is an education and career consultancy established with the aim to provide abroad study and career guidance services to students.',
                'email' => 'info@educity.com.np',
                'phone' => '01-5315603',
                'mobile' => null,
                'website' => 'educity.com.np',
                'address' => 'Bagbazar, Kathmandu, Nepal',
                'address_note' => null,
                'opening_status' => 'Open now',
                'rating_label' => 'Not yet rated (0 reviews)',
                'hours' => [
                    ['days' => 'Sunday – Friday', 'time' => '9:30 AM – 5:30 PM'],
                    ['days' => 'Saturday', 'time' => 'Closed'],
                ],
                'social' => [],
            ],
        );
    }
}
