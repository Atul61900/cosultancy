<?php

namespace Database\Seeders;

use App\Models\Scholarship;
use Illuminate\Database\Seeder;

class ScholarshipSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['title' => 'Australia Awards Scholarships', 'provider' => 'Australian Government (DFAT)', 'country' => 'australia', 'study_level' => "Master's", 'subject' => 'Any', 'min_grade_percentage' => 65, 'eligibility' => 'Citizens of eligible countries in the Indo-Pacific region; strong academic record; relevant work experience for some awards.', 'benefits' => 'Full tuition, return air travel, establishment allowance, living expenses contribution and health cover.', 'application_deadline' => 'Varies by country (typically April–May)', 'official_link' => 'https://www.dfat.gov.au/people-to-people/australia-awards', 'sort_order' => 1],
            ['title' => 'Chevening Scholarships', 'provider' => 'UK Government (FCDO)', 'country' => 'uk', 'study_level' => "Master's", 'subject' => 'Any', 'min_grade_percentage' => 60, 'eligibility' => 'Citizens of Chevening-eligible countries; undergraduate degree; at least two years of work experience.', 'benefits' => 'Full tuition, monthly living allowance, travel to/from the UK, arrival and departure allowances.', 'application_deadline' => 'Early November', 'official_link' => 'https://www.chevening.org', 'sort_order' => 2],
            ['title' => 'Fulbright Foreign Student Program', 'provider' => 'US Department of State', 'country' => 'usa', 'study_level' => "Master's", 'subject' => 'Any', 'min_grade_percentage' => null, 'eligibility' => 'Citizens of participating countries; bachelor degree; strong academic and leadership record.', 'benefits' => 'Tuition, living stipend, health insurance and travel support (varies by country).', 'application_deadline' => 'Varies by country', 'official_link' => 'https://foreign.fulbrightonline.org', 'sort_order' => 3],
            ['title' => 'DAAD Scholarships', 'provider' => 'German Academic Exchange Service', 'country' => 'germany', 'study_level' => "Master's", 'subject' => 'Any', 'min_grade_percentage' => null, 'eligibility' => 'Graduates from developing and newly industrialised countries; relevant academic background.', 'benefits' => 'Monthly stipend, travel allowance, health insurance and study/research allowance.', 'application_deadline' => 'Varies by programme', 'official_link' => 'https://www.daad.de/en/', 'sort_order' => 4],
            ['title' => 'New Zealand Scholarships', 'provider' => 'New Zealand MFAT', 'country' => 'new-zealand', 'study_level' => "Bachelor's", 'subject' => 'Any', 'min_grade_percentage' => 60, 'eligibility' => 'Citizens of eligible partner countries; strong academic record.', 'benefits' => 'Full tuition, living allowance, establishment allowance, medical insurance and travel.', 'application_deadline' => 'Varies by country', 'official_link' => 'https://www.mfat.govt.nz/en/aid-and-development/new-zealand-scholarships/', 'sort_order' => 5],
            ['title' => 'MEXT Scholarship', 'provider' => 'Japanese Government (MEXT)', 'country' => 'japan', 'study_level' => "Bachelor's", 'subject' => 'Any', 'min_grade_percentage' => null, 'eligibility' => 'International students recommended by embassies or universities; age and academic requirements apply.', 'benefits' => 'Tuition exemption, monthly allowance and round-trip airfare.', 'application_deadline' => 'Varies by embassy/university', 'official_link' => 'https://www.mext.go.jp/en/policy/education/highered/title02/detail02/sdetail02/1373897.htm', 'sort_order' => 6],
            ['title' => 'Global Korea Scholarship (GKS)', 'provider' => 'Korean Government (NIIED)', 'country' => 'south-korea', 'study_level' => "Bachelor's", 'subject' => 'Any', 'min_grade_percentage' => null, 'eligibility' => 'International students with strong academic records; age limits apply.', 'benefits' => 'Tuition, monthly allowance, airfare, settlement allowance and medical insurance.', 'application_deadline' => 'Varies by embassy/university', 'official_link' => 'https://www.studyinkorea.go.kr/en/sub/gks/allnew_invite.do', 'sort_order' => 7],
        ];

        foreach ($rows as $row) {
            Scholarship::updateOrCreate(
                ['title' => $row['title']],
                array_merge($row, ['status' => 'active']),
            );
        }
    }
}
