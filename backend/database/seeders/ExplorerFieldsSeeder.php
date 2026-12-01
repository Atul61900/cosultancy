<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\University;
use Illuminate\Database\Seeder;

/**
 * Adds indicative fee, expense, language and city data used by the Destination
 * Explorer. All values are sample estimates and should be verified in admin.
 */
class ExplorerFieldsSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'australia' => ['tuition_fees' => 'AUD 20,000–35,000 per year (indicative)', 'living_expenses' => 'AUD 18,000–25,000 per year (indicative)', 'language_requirements' => 'IELTS 6.5 overall (typical), TOEFL iBT 80+, or equivalent. Requirements vary by institution and course.', 'cities' => ['Sydney', 'Melbourne', 'Brisbane', 'Perth']],
            'uk' => ['tuition_fees' => 'GBP 15,000–28,000 per year (indicative)', 'living_expenses' => 'GBP 12,000–18,000 per year (indicative)', 'language_requirements' => 'IELTS 6.0–7.0 overall (typical), TOEFL iBT 80+, or equivalent.', 'cities' => ['London', 'Manchester', 'Birmingham', 'Edinburgh']],
            'usa' => ['tuition_fees' => 'USD 20,000–45,000 per year (indicative)', 'living_expenses' => 'USD 15,000–25,000 per year (indicative)', 'language_requirements' => 'TOEFL iBT 80+ or IELTS 6.5+ (typical); some institutions accept Duolingo.', 'cities' => ['New York', 'Boston', 'Chicago', 'Los Angeles']],
            'canada' => ['tuition_fees' => 'CAD 18,000–32,000 per year (indicative)', 'living_expenses' => 'CAD 13,000–20,000 per year (indicative)', 'language_requirements' => 'IELTS 6.5 overall (typical), TOEFL iBT 83+, or equivalent.', 'cities' => ['Toronto', 'Vancouver', 'Montreal', 'Ottawa']],
            'new-zealand' => ['tuition_fees' => 'NZD 20,000–32,000 per year (indicative)', 'living_expenses' => 'NZD 15,000–22,000 per year (indicative)', 'language_requirements' => 'IELTS 6.0–6.5 overall (typical), TOEFL iBT 80+, or equivalent.', 'cities' => ['Auckland', 'Wellington', 'Christchurch']],
            'japan' => ['tuition_fees' => 'JPY 700,000–1,200,000 per year (indicative)', 'living_expenses' => 'JPY 1,200,000–1,800,000 per year (indicative)', 'language_requirements' => 'Japanese language proficiency (JLPT N2/N1 for some courses); English-taught programmes may require IELTS 6.0+ or TOEFL 80+.', 'cities' => ['Tokyo', 'Osaka', 'Kyoto', 'Fukuoka']],
            'south-korea' => ['tuition_fees' => 'KRW 4,000,000–8,000,000 per year (indicative)', 'living_expenses' => 'KRW 8,000,000–12,000,000 per year (indicative)', 'language_requirements' => 'TOPIK level 2+ for Korean-taught courses; IELTS 5.5+ or TOEFL 80+ for English-taught programmes.', 'cities' => ['Seoul', 'Busan', 'Daejeon', 'Incheon']],
            'germany' => ['tuition_fees' => 'EUR 0–500 per year at public universities (indicative)', 'living_expenses' => 'EUR 9,000–13,000 per year (indicative)', 'language_requirements' => 'German B2/C1 for German-taught courses; IELTS 6.5+ or TOEFL 90+ for English-taught programmes.', 'cities' => ['Berlin', 'Munich', 'Heidelberg', 'Hamburg']],
        ];

        foreach ($data as $slug => $fields) {
            Destination::query()->where('slug', $slug)->update($fields);
        }

        $universityFees = [
            'australia' => 'AUD 25,000–40,000 per year (indicative)',
            'uk' => 'GBP 18,000–32,000 per year (indicative)',
            'usa' => 'USD 25,000–50,000 per year (indicative)',
            'canada' => 'CAD 20,000–35,000 per year (indicative)',
            'new-zealand' => 'NZD 22,000–35,000 per year (indicative)',
            'japan' => 'JPY 800,000–1,400,000 per year (indicative)',
            'south-korea' => 'KRW 5,000,000–9,000,000 per year (indicative)',
            'germany' => 'EUR 0–1,500 per year (indicative)',
        ];

        foreach ($universityFees as $slug => $fee) {
            $destination = Destination::query()->where('slug', $slug)->first();
            if ($destination) {
                University::query()->where('destination_id', $destination->id)->update(['tuition_fee' => $fee]);
            }
        }
    }
}
