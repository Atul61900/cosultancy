<?php

namespace Database\Seeders;

use App\Models\DocumentRequirement;
use Illuminate\Database\Seeder;

class DocumentRequirementSeeder extends Seeder
{
    public function run(): void
    {
        $docs = [
            ['name' => 'Valid passport', 'description' => 'Passport valid for at least six months beyond your intended stay.', 'required' => true],
            ['name' => 'Academic transcripts and certificates', 'description' => 'Certified copies of your latest academic records.', 'required' => true],
            ['name' => 'English proficiency test result', 'description' => 'IELTS, PTE, TOEFL or equivalent, depending on the institution.', 'required' => true],
            ['name' => 'Statement of purpose', 'description' => 'A short essay explaining your study goals and chosen course.', 'required' => true],
            ['name' => 'CV / resume', 'description' => 'Required for some postgraduate courses.', 'required' => false],
            ['name' => 'Portfolio', 'description' => 'For design, architecture and creative courses.', 'required' => false],
            ['name' => 'Proof of funds', 'description' => 'Bank statements or sponsorship letters as required by the institution and authorities.', 'required' => true],
            ['name' => 'Passport-size photographs', 'description' => 'Recent photographs meeting the institution\'s specifications.', 'required' => true],
        ];

        foreach (['australia', 'united-kingdom', 'canada', 'usa', 'new-zealand', 'germany'] as $country) {
            foreach (["Bachelor's", "Master's"] as $level) {
                DocumentRequirement::updateOrCreate(
                    ['country' => $country, 'study_level' => $level],
                    ['documents' => $docs, 'status' => 'active'],
                );
            }
        }
    }
}
