<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\University;
use Illuminate\Database\Seeder;

/**
 * Seeds the sample content that powers the public website so the frontend
 * never renders an empty catalogue before real content is verified.
 *
 * Every record created here is sample content. Real verified data should be
 * produced through the admin CRUD and replace these rows over time.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * The sample study destinations.
     *
     * @return array<int, array<string, mixed>>
     */
    private function destinations(): array
    {
        return [
            [
                'slug' => 'australia',
                'name' => 'Australia',
                'country_code' => 'au',
                'region' => 'Oceania',
                'tagline' => 'Research-led universities in vibrant, multicultural cities.',
                'summary' => 'Modern campuses, a diverse student community and a relaxed coastal lifestyle.',
                'description' => null,
                'image' => 'https://images.pexels.com/photos/36983174/pexels-photo-36983174.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=1000',
                'hero_image' => 'https://images.pexels.com/photos/33378301/pexels-photo-33378301.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=2000&h=1000',
                'image_alt' => 'Sydney Opera House and harbour, Australia',
                'fields' => ['Business & Management', 'Information Technology', 'Health Sciences', 'Hospitality & Tourism', 'Engineering'],
                'intro' => [
                    'Australia is home to a wide network of universities and vocational institutions known for practical, industry-connected learning. Students can choose from city campuses in Sydney, Melbourne and Brisbane or quieter regional options.',
                    'Our counsellors help you compare institutions, understand course structures and plan an application timeline that suits your academic background and budget.',
                ],
                'why' => [
                    ['title' => 'Industry-connected learning', 'text' => 'Many programs include practical components, projects or work-integrated learning.'],
                    ['title' => 'Diverse student community', 'text' => 'Study alongside students from across the world in welcoming, multicultural cities.'],
                    ['title' => 'Wide range of pathways', 'text' => 'Foundation, diploma, undergraduate and postgraduate pathways are available at many institutions.'],
                    ['title' => 'Quality of life', 'text' => 'Cities offering green spaces, public transport and a strong student-support culture.'],
                ],
                'admission' => [
                    'Completed academic transcripts and certificates, with certified copies where requested.',
                    'Evidence of English proficiency such as IELTS, PTE or equivalent, depending on the institution.',
                    'A statement of purpose and, for some courses, a CV or portfolio.',
                    'Proof of financial capacity as per the current requirements of the relevant authorities.',
                ],
                'student_life' => [
                    'text' => 'Campus life blends academics with clubs, sports and community events. Students often balance study with part-time activities, subject to the conditions that apply to their visa.',
                    'points' => ['Student clubs and societies', 'Beaches, parks and outdoor culture', 'Support services for international students'],
                ],
                'quick_facts' => [
                    ['label' => 'Typical intakes', 'value' => 'Early and mid-year (confirm per institution)'],
                    ['label' => 'Study levels', 'value' => 'Diploma to PhD'],
                    ['label' => 'Language', 'value' => 'English'],
                ],
                'faqs' => [
                    [
                        'q' => 'Which intakes are available in Australia?',
                        'a' => 'Most universities offer intakes in the first half and middle of the year, and some offer additional intakes. Dates differ by institution and course, so we confirm them during counselling.',
                    ],
                    [
                        'q' => 'Can I work while studying?',
                        'a' => 'Work conditions depend on your visa and are set by the Australian authorities. We will point you to the official guidance so you can plan accordingly.',
                    ],
                    [
                        'q' => 'How early should I start preparing?',
                        'a' => 'We recommend starting at least six to nine months before your intended intake to allow time for tests, documents and applications.',
                    ],
                ],
            ],
            [
                'slug' => 'uk',
                'name' => 'United Kingdom',
                'country_code' => 'gb',
                'region' => 'Europe',
                'tagline' => 'Centuries of academic tradition with a modern global outlook.',
                'summary' => 'Historic universities, focused degrees and a gateway to Europe.',
                'description' => null,
                'image' => 'https://images.pexels.com/photos/39473887/pexels-photo-39473887.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=1000',
                'hero_image' => 'https://images.pexels.com/photos/16771428/pexels-photo-16771428.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=2000&h=1000&ext=png',
                'image_alt' => 'Big Ben and the Houses of Parliament, London',
                'fields' => ['Business & Management', 'Social Sciences', 'Arts & Design', 'Engineering', 'Science'],
                'intro' => [
                    'The United Kingdom offers a long academic heritage across Oxford, Cambridge, London, Manchester, Edinburgh and many more cities. Many undergraduate degrees are structured to be completed in a focused timeframe.',
                    'We help you shortlist universities, understand entry requirements and prepare a strong personal statement for the UK application process.',
                ],
                'why' => [
                    ['title' => 'Academic heritage', 'text' => 'Globally recognised institutions with strong teaching and research traditions.'],
                    ['title' => 'Focused programs', 'text' => 'Many courses are designed with a concentrated structure and clear learning outcomes.'],
                    ['title' => 'Cultural variety', 'text' => 'Historic towns and modern cities offer very different student experiences.'],
                    ['title' => 'Travel opportunities', 'text' => 'Easy access to European destinations during breaks.'],
                ],
                'admission' => [
                    'Academic transcripts and, for some courses, predicted or final grades.',
                    'English-language evidence such as IELTS or equivalent accepted by the university.',
                    'A personal statement and references, depending on the course.',
                    'Financial documentation as outlined by the relevant visa authority.',
                ],
                'student_life' => [
                    'text' => 'From collegiate traditions to bustling city campuses, student life in the UK is social, cultural and connected. Students\' unions run hundreds of societies and activities.',
                    'points' => ['Students\' unions and societies', 'Museums, theatre and music', 'Efficient national rail and bus networks'],
                ],
                'quick_facts' => [
                    ['label' => 'Typical intakes', 'value' => 'Autumn main intake, selected others'],
                    ['label' => 'Study levels', 'value' => 'Foundation to PhD'],
                    ['label' => 'Language', 'value' => 'English'],
                ],
                'faqs' => [
                    [
                        'q' => 'Is the application process centralised?',
                        'a' => 'Undergraduate applications are commonly handled through a central service, while postgraduate applications are often made directly to universities. We guide you through the right route.',
                    ],
                    [
                        'q' => 'Do I need a foundation program?',
                        'a' => 'It depends on your previous qualifications and the course you choose. We review your profile and suggest suitable pathways.',
                    ],
                    [
                        'q' => 'When should I apply?',
                        'a' => 'Deadlines vary. We suggest preparing your documents well ahead of time so you can apply early.',
                    ],
                ],
            ],
            [
                'slug' => 'usa',
                'name' => 'United States',
                'country_code' => 'us',
                'region' => 'North America',
                'tagline' => 'Flexible degrees across some of the world\'s most diverse campuses.',
                'summary' => 'Broad curricula, research opportunities and vibrant campus communities.',
                'description' => null,
                'image' => 'https://images.pexels.com/photos/37444531/pexels-photo-37444531.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=1000',
                'hero_image' => 'https://images.pexels.com/photos/37444539/pexels-photo-37444539.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=2000&h=1000',
                'image_alt' => 'Historic brick university building in autumn, United States',
                'fields' => ['Information Technology', 'Engineering', 'Business & Management', 'Science', 'Health Sciences'],
                'intro' => [
                    'The United States offers thousands of institutions, from large public research universities to small liberal-arts colleges. Many degrees allow you to explore subjects before choosing a major.',
                    'We help you compare institution types, understand standardised-test requirements where applicable and build a balanced application list.',
                ],
                'why' => [
                    ['title' => 'Flexible curriculum', 'text' => 'Many undergraduate programs let you explore before specialising.'],
                    ['title' => 'Research opportunities', 'text' => 'Strong laboratories, internships and project-based learning at many institutions.'],
                    ['title' => 'Campus communities', 'text' => 'Residential campuses with sports, arts and student organisations.'],
                    ['title' => 'Choice of institutions', 'text' => 'Public, private, large and small institutions across many states.'],
                ],
                'admission' => [
                    'Academic transcripts and, for some institutions, standardised test scores.',
                    'English proficiency evidence such as TOEFL, IELTS or Duolingo, as accepted.',
                    'Essays, recommendation letters and a record of activities.',
                    'Financial documentation as required by the institution and visa authorities.',
                ],
                'student_life' => [
                    'text' => 'Many students live on or near campus and take part in clubs, athletics and community service. College towns often form close-knit communities.',
                    'points' => ['Residential campus life', 'Collegiate sports and events', 'Career centres and internship programs'],
                ],
                'quick_facts' => [
                    ['label' => 'Typical intakes', 'value' => 'Fall main intake, selected spring'],
                    ['label' => 'Study levels', 'value' => 'Associate to PhD'],
                    ['label' => 'Language', 'value' => 'English'],
                ],
                'faqs' => [
                    [
                        'q' => 'Are standardised tests mandatory?',
                        'a' => 'Policies differ by university and change over time. We check the current policy for each institution on your shortlist.',
                    ],
                    [
                        'q' => 'How are applications evaluated?',
                        'a' => 'Many universities use a holistic review of grades, essays, activities and recommendations. We help you present a coherent profile.',
                    ],
                    [
                        'q' => 'How do I compare so many universities?',
                        'a' => 'We narrow options by subject, budget, location and campus culture so your list stays focused.',
                    ],
                ],
            ],
            [
                'slug' => 'canada',
                'name' => 'Canada',
                'country_code' => 'ca',
                'region' => 'North America',
                'tagline' => 'Welcoming campuses, safe cities and respected qualifications.',
                'summary' => 'Quality education in some of the world\'s most liveable cities.',
                'description' => null,
                'image' => 'https://images.pexels.com/photos/25696388/pexels-photo-25696388.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=1000',
                'hero_image' => 'https://images.pexels.com/photos/13420120/pexels-photo-13420120.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=2000&h=1000',
                'image_alt' => 'Toronto skyline with the CN Tower, Canada',
                'fields' => ['Information Technology', 'Engineering', 'Business & Management', 'Health Sciences', 'Science'],
                'intro' => [
                    'Canada\'s universities and colleges are known for quality teaching, co-operative education options and diverse communities. Cities such as Toronto, Vancouver and Montréal each offer a different student experience.',
                    'Our counsellors help you understand the difference between universities and colleges, plan your finances and prepare strong applications.',
                ],
                'why' => [
                    ['title' => 'Co-operative education', 'text' => 'Many programs integrate paid work terms with academic study.'],
                    ['title' => 'Liveable cities', 'text' => 'Consistently popular for safety, public services and multicultural communities.'],
                    ['title' => 'Universities and colleges', 'text' => 'A broad choice of degree, diploma and certificate programs.'],
                    ['title' => 'Natural landscapes', 'text' => 'Mountains, lakes and national parks within reach of most campuses.'],
                ],
                'admission' => [
                    'Academic transcripts with the required grades for your chosen program.',
                    'English or French proficiency evidence as accepted by the institution.',
                    'Statement of purpose and, for some programs, references or a portfolio.',
                    'Financial documentation as outlined by the relevant authorities.',
                ],
                'student_life' => [
                    'text' => 'Campuses are active year-round, with winter sports, cultural festivals and student-led initiatives. Large cities offer a wide range of food, arts and community groups.',
                    'points' => ['Multicultural communities', 'Winter and outdoor activities', 'Student services and career support'],
                ],
                'quick_facts' => [
                    ['label' => 'Typical intakes', 'value' => 'Fall, winter and selected summer'],
                    ['label' => 'Study levels', 'value' => 'Certificate to PhD'],
                    ['label' => 'Languages', 'value' => 'English and French'],
                ],
                'faqs' => [
                    [
                        'q' => 'What is the difference between a university and a college?',
                        'a' => 'Universities mainly offer degree programs with a research focus, while colleges often provide diplomas and applied programs. Some colleges also award degrees.',
                    ],
                    [
                        'q' => 'Are co-op programs available?',
                        'a' => 'Many institutions offer co-operative education streams. Availability varies by course and may have additional requirements.',
                    ],
                    [
                        'q' => 'How should I plan my finances?',
                        'a' => 'We provide a planning worksheet covering tuition, living costs and documentation, always referencing official guidance.',
                    ],
                ],
            ],
            [
                'slug' => 'new-zealand',
                'name' => 'New Zealand',
                'country_code' => 'nz',
                'region' => 'Oceania',
                'tagline' => 'Small classes, supportive communities and breathtaking landscapes.',
                'summary' => 'Welcoming universities set within remarkable natural scenery.',
                'description' => null,
                'image' => 'https://images.pexels.com/photos/11570873/pexels-photo-11570873.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=1000',
                'hero_image' => 'https://images.pexels.com/photos/40522883/pexels-photo-40522883.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=2000&h=1000',
                'image_alt' => 'Queenstown and Lake Wakatipu, New Zealand',
                'fields' => ['Hospitality & Tourism', 'Science', 'Business & Management', 'Information Technology', 'Health Sciences'],
                'intro' => [
                    'New Zealand combines a supportive education system with an outdoor lifestyle. Institutions are generally smaller, which often means closer interaction with lecturers and classmates.',
                    'We help you explore universities, polytechnics and pathway options in cities such as Auckland, Wellington and Christchurch.',
                ],
                'why' => [
                    ['title' => 'Supportive environment', 'text' => 'Smaller class sizes and a strong pastoral-care culture.'],
                    ['title' => 'Outdoor lifestyle', 'text' => 'Hiking, beaches and mountains close to most cities.'],
                    ['title' => 'Practical pathways', 'text' => 'Universities and institutes of technology with applied programs.'],
                    ['title' => 'English-speaking', 'text' => 'An English-language environment with a friendly, informal culture.'],
                ],
                'admission' => [
                    'Academic transcripts and certificates.',
                    'English-language evidence such as IELTS or PTE as accepted by the institution.',
                    'Statement of purpose and supporting documents for your chosen program.',
                    'Financial documentation as required by the relevant authorities.',
                ],
                'student_life' => [
                    'text' => 'Student life is relaxed and community-focused. Many students enjoy weekend trips, sports and cultural events alongside their studies.',
                    'points' => ['Close-knit campuses', 'Nature and adventure activities', 'International student support offices'],
                ],
                'quick_facts' => [
                    ['label' => 'Typical intakes', 'value' => 'Early and mid-year (confirm per institution)'],
                    ['label' => 'Study levels', 'value' => 'Certificate to PhD'],
                    ['label' => 'Language', 'value' => 'English'],
                ],
                'faqs' => [
                    [
                        'q' => 'Is New Zealand suitable for first-time international students?',
                        'a' => 'Many students value its supportive environment. We discuss your goals and comfort level to help you decide.',
                    ],
                    [
                        'q' => 'Which subjects are popular?',
                        'a' => 'Popular areas include tourism, agriculture-related sciences, business and IT, though options are broad.',
                    ],
                    [
                        'q' => 'How do I choose between cities?',
                        'a' => 'We compare living costs, climate, campus culture and program availability for each city.',
                    ],
                ],
            ],
            [
                'slug' => 'japan',
                'name' => 'Japan',
                'country_code' => 'jp',
                'region' => 'Asia',
                'tagline' => 'Where deep tradition meets technology and innovation.',
                'summary' => 'Respected universities, advanced technology and a rich culture.',
                'description' => null,
                'image' => 'https://images.pexels.com/photos/20704787/pexels-photo-20704787.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1000&h=1400',
                'hero_image' => 'https://images.pexels.com/photos/31298879/pexels-photo-31298879.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=2000&h=1000',
                'image_alt' => 'Tokyo skyline, Japan',
                'fields' => ['Engineering', 'Information Technology', 'Arts & Design', 'Social Sciences', 'Science'],
                'intro' => [
                    'Japan offers a distinctive study experience with strong programs in engineering, technology, design and language studies. Some universities provide degree programs taught in English.',
                    'We guide you through language-school routes, English-taught programs and scholarship options that may be available to international students.',
                ],
                'why' => [
                    ['title' => 'Technology and innovation', 'text' => 'Leading research environments in robotics, engineering and sciences.'],
                    ['title' => 'Language and culture', 'text' => 'Learn Japanese while experiencing a unique cultural environment.'],
                    ['title' => 'Safe, efficient cities', 'text' => 'Reliable public transport and well-organised campuses.'],
                    ['title' => 'Scholarship pathways', 'text' => 'Government and institutional scholarships may be available; eligibility varies.'],
                ],
                'admission' => [
                    'Academic transcripts and certificates, with translations where required.',
                    'Japanese or English proficiency evidence depending on the language of instruction.',
                    'Entrance examinations or interviews for selected programs.',
                    'Financial documentation as outlined by the relevant authorities.',
                ],
                'student_life' => [
                    'text' => 'Students enjoy a balance of focused study, club activities and cultural exploration. Seasonal festivals and local cuisine make daily life memorable.',
                    'points' => ['Campus clubs and circles', 'Seasonal festivals and cuisine', 'Highly developed public transport'],
                ],
                'quick_facts' => [
                    ['label' => 'Typical intakes', 'value' => 'Spring and autumn'],
                    ['label' => 'Study levels', 'value' => 'Language course to PhD'],
                    ['label' => 'Languages', 'value' => 'Japanese and English-taught options'],
                ],
                'faqs' => [
                    [
                        'q' => 'Do I need to speak Japanese?',
                        'a' => 'Not for English-taught programs, though basic Japanese greatly improves daily life. We also advise on language-school routes.',
                    ],
                    [
                        'q' => 'Are scholarships available?',
                        'a' => 'Several scholarships exist, but eligibility and deadlines change. We review current options with you.',
                    ],
                    [
                        'q' => 'When is the main intake?',
                        'a' => 'Many programs begin in spring, with some starting in autumn. We confirm dates for each program.',
                    ],
                ],
            ],
            [
                'slug' => 'south-korea',
                'name' => 'South Korea',
                'country_code' => 'kr',
                'region' => 'Asia',
                'tagline' => 'Dynamic cities, leading technology and a global cultural presence.',
                'summary' => 'Innovative universities in one of Asia\'s most connected countries.',
                'description' => null,
                'image' => 'https://images.pexels.com/photos/33019223/pexels-photo-33019223.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1000&h=1400',
                'hero_image' => 'https://images.pexels.com/photos/19751382/pexels-photo-19751382.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=2000&h=1000',
                'image_alt' => 'Gyeongbokgung Palace, Seoul, South Korea',
                'fields' => ['Engineering', 'Information Technology', 'Business & Management', 'Arts & Design', 'Social Sciences'],
                'intro' => [
                    'South Korea combines advanced technology with a vibrant cultural scene. Universities in Seoul, Busan and other cities offer both Korean-taught and English-taught programs.',
                    'We help you evaluate language requirements, compare institutions and understand scholarship options offered by universities and agencies.',
                ],
                'why' => [
                    ['title' => 'Technology leadership', 'text' => 'Strong programs in electronics, IT and engineering.'],
                    ['title' => 'Cultural influence', 'text' => 'Experience Korean language, media, design and cuisine first-hand.'],
                    ['title' => 'Connected cities', 'text' => 'Modern infrastructure and reliable transport.'],
                    ['title' => 'Scholarship options', 'text' => 'Institutional and government scholarships may be available; criteria vary.'],
                ],
                'admission' => [
                    'Academic transcripts and certificates.',
                    'Korean (e.g., TOPIK) or English proficiency evidence depending on the program.',
                    'Study plan, recommendation letters or portfolio for selected programs.',
                    'Financial documentation as outlined by the relevant authorities.',
                ],
                'student_life' => [
                    'text' => 'Campus life is lively, with student clubs, festivals and a strong café and study culture. Seoul offers a wide range of cultural experiences.',
                    'points' => ['Active student clubs', 'Café and study culture', 'Efficient metro and rail'],
                ],
                'quick_facts' => [
                    ['label' => 'Typical intakes', 'value' => 'Spring and fall'],
                    ['label' => 'Study levels', 'value' => 'Language course to PhD'],
                    ['label' => 'Languages', 'value' => 'Korean and English-taught options'],
                ],
                'faqs' => [
                    [
                        'q' => 'Is Korean language required?',
                        'a' => 'Many programs require Korean, but English-taught options exist at several universities. We help you pick the right track.',
                    ],
                    [
                        'q' => 'Can I study Korean first?',
                        'a' => 'Many universities run language institutes. We discuss whether this pathway suits your goals.',
                    ],
                    [
                        'q' => 'Are scholarships available?',
                        'a' => 'Yes, various scholarships exist. Conditions change each year, so we check current details.',
                    ],
                ],
            ],
            [
                'slug' => 'germany',
                'name' => 'Germany',
                'country_code' => 'de',
                'region' => 'Europe',
                'tagline' => 'Renowned engineering and research in the heart of Europe.',
                'summary' => 'Strong technical universities and a practice-oriented education culture.',
                'description' => null,
                'image' => 'https://images.pexels.com/photos/33719137/pexels-photo-33719137.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1000&h=1400',
                'hero_image' => 'https://images.pexels.com/photos/19429284/pexels-photo-19429284.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=2000&h=1000',
                'image_alt' => 'Heidelberg Old Bridge and castle, Germany',
                'fields' => ['Engineering', 'Science', 'Information Technology', 'Business & Management', 'Social Sciences'],
                'intro' => [
                    'Germany is known for strong engineering, natural sciences and applied research. Many universities offer English-taught master\'s programs alongside German-taught degrees.',
                    'We help you understand admission routes, blocked-account style financial planning, language requirements and the documentation needed for your chosen program.',
                ],
                'why' => [
                    ['title' => 'Engineering excellence', 'text' => 'Respected technical universities and universities of applied sciences.'],
                    ['title' => 'Practical orientation', 'text' => 'Strong links between universities, research institutes and industry.'],
                    ['title' => 'Central location', 'text' => 'Travel easily across Europe.'],
                    ['title' => 'English-taught options', 'text' => 'A growing number of programs, especially at master\'s level.'],
                ],
                'admission' => [
                    'Academic transcripts and degree certificates, often with certified translations.',
                    'German or English language proficiency, depending on the program.',
                    'Motivation letter, CV and sometimes uni-assist or direct applications.',
                    'Financial proof as outlined by the relevant authorities.',
                ],
                'student_life' => [
                    'text' => 'German university towns are lively and student-friendly. Semester tickets often include local transport, and many cities offer affordable cultural activities.',
                    'points' => ['Historic university towns', 'Student housing and semester tickets', 'Cultural and sporting events'],
                ],
                'quick_facts' => [
                    ['label' => 'Typical intakes', 'value' => 'Winter and summer semesters'],
                    ['label' => 'Study levels', 'value' => "Bachelor's to PhD"],
                    ['label' => 'Languages', 'value' => 'German and English-taught options'],
                ],
                'faqs' => [
                    [
                        'q' => 'Do I need to speak German?',
                        'a' => 'Not for English-taught programs, but learning German helps with daily life. We guide you on language preparation.',
                    ],
                    [
                        'q' => 'How do applications work?',
                        'a' => 'Some universities use a central assessment service while others accept direct applications. We check each university\'s route.',
                    ],
                    [
                        'q' => 'How should I plan finances?',
                        'a' => 'We help you plan for living costs and documentation, referring to official guidance for current requirements.',
                    ],
                ],
            ],
        ];
    }

    /**
     * The sample universities.
     *
     * @return array<int, array<string, mixed>>
     */
    private function universities(): array
    {
        $galleries = [
            'library' => 'https://images.pexels.com/photos/8199558/pexels-photo-8199558.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=800',
            'library2' => 'https://images.pexels.com/photos/6549913/pexels-photo-6549913.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=800',
            'studentsStairs' => 'https://images.pexels.com/photos/8199169/pexels-photo-8199169.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=800',
            'dorm' => 'https://images.pexels.com/photos/5158945/pexels-photo-5158945.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=800',
            'graduation' => 'https://images.pexels.com/photos/8093039/pexels-photo-8093039.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=800',
        ];

        return [
            [
                'destination_slug' => 'australia',
                'name' => 'University of Melbourne',
                'slug' => 'university-of-melbourne',
                'country' => 'Australia',
                'code' => 'au',
                'city' => 'Melbourne',
                'university_type' => 'Public',
                'image' => 'https://images.pexels.com/photos/35069077/pexels-photo-35069077.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=900',
                'image_caption' => null,
                'overview' => 'The University of Melbourne is a public research university based in Melbourne, Victoria. Its Parkville campus is known for historic Gothic architecture alongside modern teaching spaces.',
                'levels' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'fields' => ['Business & Management', 'Arts & Design', 'Health Sciences', 'Science'],
                'programs' => ['Business and Commerce', 'Biomedical Science', 'Architecture and Design', 'Arts and Humanities', 'Environmental Science'],
                'admission' => ['Academic transcripts for your previous study', 'English-language evidence as accepted by the university', 'Statement of purpose or personal statement where required'],
                'location' => 'Parkville, Melbourne, Victoria, Australia',
                'gallery' => [$galleries['library'], $galleries['studentsStairs'], $galleries['dorm'], $galleries['graduation']],
            ],
            [
                'destination_slug' => 'australia',
                'name' => 'University of Sydney',
                'slug' => 'university-of-sydney',
                'country' => 'Australia',
                'code' => 'au',
                'city' => 'Sydney',
                'university_type' => 'Public',
                'image' => 'https://images.pexels.com/photos/34494498/pexels-photo-34494498.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=900',
                'image_caption' => null,
                'overview' => 'The University of Sydney is a public research university in New South Wales, recognised for its sandstone Quadrangle and a broad range of faculties across several campuses.',
                'levels' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'fields' => ['Business & Management', 'Health Sciences', 'Engineering', 'Social Sciences'],
                'programs' => ['Commerce', 'Health Sciences', 'Engineering and IT', 'Law and Social Sciences', 'Architecture'],
                'admission' => ['Academic transcripts and certificates', 'English-language evidence as accepted by the university', 'Additional documents for selected faculties'],
                'location' => 'Camperdown / Darlington, Sydney, New South Wales, Australia',
                'gallery' => [$galleries['library'], $galleries['library2'], $galleries['studentsStairs'], $galleries['dorm']],
            ],
            [
                'destination_slug' => 'uk',
                'name' => 'University of Oxford',
                'slug' => 'university-of-oxford',
                'country' => 'United Kingdom',
                'code' => 'gb',
                'city' => 'Oxford',
                'university_type' => 'Public',
                'image' => 'https://images.pexels.com/photos/29678085/pexels-photo-29678085.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=900',
                'image_caption' => null,
                'overview' => 'The University of Oxford is a collegiate research university in Oxford, England. The city is known for its historic architecture, including the Radcliffe Camera and Bodleian Libraries.',
                'levels' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'fields' => ['Social Sciences', 'Science', 'Arts & Design', 'Health Sciences'],
                'programs' => ['Philosophy, Politics and Economics', 'Medical Sciences', 'Engineering Science', 'Modern Languages', 'Computer Science'],
                'admission' => ['Strong academic record in relevant subjects', 'Written work, tests or interviews for many courses', 'English-language evidence where applicable'],
                'location' => 'Oxford, Oxfordshire, England, United Kingdom',
                'gallery' => [$galleries['library'], $galleries['library2'], $galleries['studentsStairs'], $galleries['graduation']],
            ],
            [
                'destination_slug' => 'uk',
                'name' => 'University of Cambridge',
                'slug' => 'university-of-cambridge',
                'country' => 'United Kingdom',
                'code' => 'gb',
                'city' => 'Cambridge',
                'university_type' => 'Public',
                'image' => 'https://images.pexels.com/photos/32783000/pexels-photo-32783000.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=900',
                'image_caption' => null,
                'overview' => 'The University of Cambridge is a collegiate research university in Cambridge, England, with an iconic skyline featuring King\'s College Chapel.',
                'levels' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'fields' => ['Science', 'Engineering', 'Social Sciences', 'Arts & Design'],
                'programs' => ['Natural Sciences', 'Engineering', 'Economics', 'Mathematics', 'Architecture'],
                'admission' => ['Strong academic record in relevant subjects', 'Tests or interviews for many courses', 'English-language evidence where applicable'],
                'location' => 'Cambridge, Cambridgeshire, England, United Kingdom',
                'gallery' => [$galleries['library'], $galleries['studentsStairs'], $galleries['dorm'], $galleries['graduation']],
            ],
            [
                'destination_slug' => 'uk',
                'name' => 'University of Manchester',
                'slug' => 'university-of-manchester',
                'country' => 'United Kingdom',
                'code' => 'gb',
                'city' => 'Manchester',
                'university_type' => 'Public',
                'image' => 'https://images.pexels.com/photos/7518641/pexels-photo-7518641.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=900',
                'image_caption' => null,
                'overview' => 'The University of Manchester is a large public research university in northern England, known for its Gothic Revival buildings and modern business school.',
                'levels' => ['Foundation', 'Bachelor\'s', 'Master\'s', 'PhD'],
                'fields' => ['Business & Management', 'Engineering', 'Information Technology', 'Science'],
                'programs' => ['Business and Management', 'Computer Science', 'Mechanical and Civil Engineering', 'Biological Sciences', 'Law'],
                'admission' => ['Academic transcripts and certificates', 'English-language evidence as accepted by the university', 'Personal statement and references where required'],
                'location' => 'Oxford Road, Manchester, England, United Kingdom',
                'gallery' => [$galleries['library'], $galleries['studentsStairs'], $galleries['dorm'], $galleries['graduation']],
            ],
            [
                'destination_slug' => 'canada',
                'name' => 'University of Toronto',
                'slug' => 'university-of-toronto',
                'country' => 'Canada',
                'code' => 'ca',
                'city' => 'Toronto',
                'university_type' => 'Public',
                'image' => 'https://images.pexels.com/photos/12026332/pexels-photo-12026332.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=900',
                'image_caption' => null,
                'overview' => 'The University of Toronto is a public research university with its St. George campus in downtown Toronto, notable for historic Gothic and Romanesque buildings such as University College.',
                'levels' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'fields' => ['Information Technology', 'Science', 'Health Sciences', 'Social Sciences'],
                'programs' => ['Computer Science', 'Life Sciences', 'Rotman Commerce', 'Engineering Science', 'Public Health'],
                'admission' => ['Academic transcripts with required prerequisites', 'English-language evidence as accepted by the university', 'Supplementary applications for selected programs'],
                'location' => 'St. George Campus, Toronto, Ontario, Canada',
                'gallery' => [$galleries['library'], $galleries['library2'], $galleries['dorm'], $galleries['graduation']],
            ],
            [
                'destination_slug' => 'canada',
                'name' => 'University of British Columbia',
                'slug' => 'university-of-british-columbia',
                'country' => 'Canada',
                'code' => 'ca',
                'city' => 'Vancouver',
                'university_type' => 'Public',
                'image' => 'https://images.pexels.com/photos/33126959/pexels-photo-33126959.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=900',
                'image_caption' => null,
                'overview' => 'The University of British Columbia is a public research university with a major campus in Vancouver, set beside forest and ocean landscapes.',
                'levels' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'fields' => ['Engineering', 'Science', 'Business & Management', 'Arts & Design'],
                'programs' => ['Applied Science (Engineering)', 'Sauder Business', 'Forestry and Environment', 'Arts', 'Kinesiology'],
                'admission' => ['Academic transcripts and certificates', 'English-language evidence as accepted by the university', 'Personal profile questions for selected programs'],
                'location' => 'Point Grey Campus, Vancouver, British Columbia, Canada',
                'gallery' => [$galleries['library'], $galleries['library2'], $galleries['studentsStairs'], $galleries['graduation']],
            ],
            [
                'destination_slug' => 'usa',
                'name' => 'Arizona State University',
                'slug' => 'arizona-state-university',
                'country' => 'United States',
                'code' => 'us',
                'city' => 'Tempe',
                'university_type' => 'Public',
                'image' => 'https://images.pexels.com/photos/16922246/pexels-photo-16922246.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=900',
                'image_caption' => null,
                'overview' => 'Arizona State University is a large public research university with its main campus in Tempe, Arizona, recognisable by its palm-lined walkways and modern architecture.',
                'levels' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'fields' => ['Engineering', 'Information Technology', 'Business & Management', 'Science'],
                'programs' => ['Engineering', 'Computer Science', 'Business', 'Sustainability', 'Design and the Arts'],
                'admission' => ['Academic transcripts', 'English-language evidence such as TOEFL or IELTS', 'Program-specific requirements'],
                'location' => 'Tempe, Arizona, United States',
                'gallery' => [$galleries['library'], $galleries['studentsStairs'], $galleries['dorm'], $galleries['graduation']],
            ],
            [
                'destination_slug' => 'usa',
                'name' => 'Michigan State University',
                'slug' => 'michigan-state-university',
                'country' => 'United States',
                'code' => 'us',
                'city' => 'East Lansing',
                'university_type' => 'Public',
                'image' => 'https://images.pexels.com/photos/37444533/pexels-photo-37444533.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=900',
                'image_caption' => null,
                'overview' => 'Michigan State University is a public research university in East Lansing, Michigan, known for its large green campus and historic brick buildings.',
                'levels' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'fields' => ['Science', 'Engineering', 'Business & Management', 'Hospitality & Tourism'],
                'programs' => ['Agriculture and Natural Resources', 'Engineering', 'Broad College of Business', 'Hospitality Business', 'Communication Arts'],
                'admission' => ['Academic transcripts', 'English-language evidence as accepted by the university', 'Program-specific requirements'],
                'location' => 'East Lansing, Michigan, United States',
                'gallery' => [$galleries['library'], $galleries['library2'], $galleries['studentsStairs'], $galleries['dorm']],
            ],
            [
                'destination_slug' => 'new-zealand',
                'name' => 'University of Auckland',
                'slug' => 'university-of-auckland',
                'country' => 'New Zealand',
                'code' => 'nz',
                'city' => 'Auckland',
                'university_type' => 'Public',
                'image' => 'https://images.pexels.com/photos/22468535/pexels-photo-22468535.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=900',
                'image_caption' => 'Representative photograph of Auckland city',
                'overview' => 'The University of Auckland is a public research university in New Zealand\'s largest city, with a central city campus and a diverse student community.',
                'levels' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'fields' => ['Business & Management', 'Engineering', 'Health Sciences', 'Science'],
                'programs' => ['Business and Economics', 'Engineering', 'Medical and Health Sciences', 'Science', 'Creative Arts and Industries'],
                'admission' => ['Academic transcripts and certificates', 'English-language evidence as accepted by the university', 'Program-specific requirements'],
                'location' => 'Auckland CBD, Auckland, New Zealand',
                'gallery' => [$galleries['library'], $galleries['studentsStairs'], $galleries['dorm'], $galleries['graduation']],
            ],
            [
                'destination_slug' => 'japan',
                'name' => 'University of Tokyo',
                'slug' => 'university-of-tokyo',
                'country' => 'Japan',
                'code' => 'jp',
                'city' => 'Tokyo',
                'university_type' => 'Public',
                'image' => 'https://images.pexels.com/photos/31381751/pexels-photo-31381751.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=900',
                'image_caption' => 'Representative photograph of Tokyo',
                'overview' => 'The University of Tokyo is a national research university in Japan\'s capital with a strong reputation in science and engineering, and a growing number of English-taught programs.',
                'levels' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'fields' => ['Engineering', 'Science', 'Social Sciences', 'Information Technology'],
                'programs' => ['Engineering', 'Science', 'Economics', 'Information Science', 'Global Studies'],
                'admission' => ['Academic transcripts and certificates', 'Japanese or English proficiency as per program', 'Entrance examinations or interviews where applicable'],
                'location' => 'Hongo / Komaba, Tokyo, Japan',
                'gallery' => [$galleries['library'], $galleries['library2'], $galleries['studentsStairs'], $galleries['dorm']],
            ],
            [
                'destination_slug' => 'south-korea',
                'name' => 'Seoul National University',
                'slug' => 'seoul-national-university',
                'country' => 'South Korea',
                'code' => 'kr',
                'city' => 'Seoul',
                'university_type' => 'Public',
                'image' => 'https://images.pexels.com/photos/18470534/pexels-photo-18470534.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=900',
                'image_caption' => null,
                'overview' => 'Seoul National University is a national research university in South Korea\'s capital, with a wooded campus on the slopes of Gwanak Mountain.',
                'levels' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'fields' => ['Engineering', 'Science', 'Social Sciences', 'Business & Management'],
                'programs' => ['Engineering', 'Natural Sciences', 'Business Administration', 'Social Sciences', 'Humanities'],
                'admission' => ['Academic transcripts and certificates', 'Korean or English proficiency as per program', 'Study plan and recommendation letters'],
                'location' => 'Gwanak-gu, Seoul, South Korea',
                'gallery' => [$galleries['library'], $galleries['studentsStairs'], $galleries['dorm'], $galleries['graduation']],
            ],
            [
                'destination_slug' => 'germany',
                'name' => 'Heidelberg University',
                'slug' => 'heidelberg-university',
                'country' => 'Germany',
                'code' => 'de',
                'city' => 'Heidelberg',
                'university_type' => 'Public',
                'image' => 'https://images.pexels.com/photos/5644314/pexels-photo-5644314.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=900',
                'image_caption' => 'Representative photograph of Heidelberg',
                'overview' => 'Heidelberg University is a public research university in the historic Neckar river town of Heidelberg, with strong programs in the sciences, medicine and humanities.',
                'levels' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'fields' => ['Science', 'Health Sciences', 'Social Sciences', 'Arts & Design'],
                'programs' => ['Medicine', 'Physics and Astronomy', 'Molecular Biosciences', 'Political Science', 'Modern Languages'],
                'admission' => ['Academic transcripts, often with certified translations', 'German or English proficiency as per program', 'Motivation letter and CV'],
                'location' => 'Heidelberg, Baden-Württemberg, Germany',
                'gallery' => [$galleries['library'], $galleries['studentsStairs'], $galleries['dorm'], $galleries['graduation']],
            ],
        ];
    }

    /**
     * The sample course catalogue.
     *
     * @return array<int, array<string, mixed>>
     */
    private function courses(): array
    {
        return [
            [
                'slug' => 'bachelor-business-administration',
                'title' => 'Bachelor of Business Administration',
                'subject' => 'Business & Management',
                'study_level' => 'Bachelor\'s',
                'summary' => 'Build a foundation in management, marketing, finance and organisational behaviour.',
                'duration' => '3–4 years (typical)',
                'description' => null,
                'careers' => ['Business analyst', 'Marketing executive', 'Operations coordinator'],
                'modules' => ['Principles of Management', 'Marketing Fundamentals', 'Financial Accounting', 'Business Analytics'],
            ],
            [
                'slug' => 'master-business-administration',
                'title' => 'Master of Business Administration (MBA)',
                'subject' => 'Business & Management',
                'study_level' => 'Master\'s',
                'summary' => 'Develop strategic leadership and decision-making skills for senior management roles.',
                'duration' => '1–2 years (typical)',
                'description' => null,
                'careers' => ['Project manager', 'Consultant', 'Business development lead'],
                'modules' => ['Strategic Management', 'Leadership', 'Corporate Finance', 'Global Markets'],
            ],
            [
                'slug' => 'bachelor-computer-science',
                'title' => 'Bachelor of Computer Science',
                'subject' => 'Information Technology',
                'study_level' => 'Bachelor\'s',
                'summary' => 'Learn programming, algorithms, systems and software engineering with practical projects.',
                'duration' => '3–4 years (typical)',
                'description' => null,
                'careers' => ['Software developer', 'Systems analyst', 'Data engineer'],
                'modules' => ['Programming Foundations', 'Data Structures', 'Databases', 'Software Engineering'],
            ],
            [
                'slug' => 'master-data-science',
                'title' => 'Master of Data Science',
                'subject' => 'Information Technology',
                'study_level' => 'Master\'s',
                'summary' => 'Apply statistics, machine learning and data engineering to real-world problems.',
                'duration' => '1–2 years (typical)',
                'description' => null,
                'careers' => ['Data scientist', 'Machine-learning engineer', 'BI developer'],
                'modules' => ['Statistical Learning', 'Machine Learning', 'Data Engineering', 'Capstone Project'],
            ],
            [
                'slug' => 'diploma-information-technology',
                'title' => 'Diploma of Information Technology',
                'subject' => 'Information Technology',
                'study_level' => 'Diploma',
                'summary' => 'A practical pathway into networks, web development and IT support.',
                'duration' => '1–2 years (typical)',
                'description' => null,
                'careers' => ['IT support officer', 'Web developer', 'Network technician'],
                'modules' => ['Networking Basics', 'Web Development', 'Cyber Security Fundamentals'],
            ],
            [
                'slug' => 'bachelor-civil-engineering',
                'title' => 'Bachelor of Civil Engineering',
                'subject' => 'Engineering',
                'study_level' => 'Bachelor\'s',
                'summary' => 'Design and manage infrastructure projects including structures, transport and water systems.',
                'duration' => '3–4 years (typical)',
                'description' => null,
                'careers' => ['Civil engineer', 'Site engineer', 'Structural designer'],
                'modules' => ['Structural Analysis', 'Geotechnics', 'Hydraulics', 'Construction Management'],
            ],
            [
                'slug' => 'master-mechanical-engineering',
                'title' => 'Master of Mechanical Engineering',
                'subject' => 'Engineering',
                'study_level' => 'Master\'s',
                'summary' => 'Advance your knowledge in design, thermodynamics, robotics and manufacturing.',
                'duration' => '1.5–2 years (typical)',
                'description' => null,
                'careers' => ['Mechanical engineer', 'R&D engineer', 'Robotics specialist'],
                'modules' => ['Advanced Mechanics', 'Robotics', 'Thermal Systems', 'Thesis'],
            ],
            [
                'slug' => 'bachelor-nursing',
                'title' => 'Bachelor of Nursing',
                'subject' => 'Health Sciences',
                'study_level' => 'Bachelor\'s',
                'summary' => 'Combine clinical placements and theory to prepare for a career in healthcare.',
                'duration' => '3–4 years (typical)',
                'description' => null,
                'careers' => ['Registered nurse', 'Community health worker', 'Clinical coordinator'],
                'modules' => ['Anatomy and Physiology', 'Clinical Practice', 'Mental Health Nursing', 'Professional Ethics'],
            ],
            [
                'slug' => 'master-public-health',
                'title' => 'Master of Public Health',
                'subject' => 'Health Sciences',
                'study_level' => 'Master\'s',
                'summary' => 'Study epidemiology, health policy and community health programs.',
                'duration' => '1–2 years (typical)',
                'description' => null,
                'careers' => ['Public health officer', 'Health program manager', 'Policy analyst'],
                'modules' => ['Epidemiology', 'Biostatistics', 'Health Policy', 'Global Health'],
            ],
            [
                'slug' => 'bachelor-hospitality-management',
                'title' => 'Bachelor of Hospitality Management',
                'subject' => 'Hospitality & Tourism',
                'study_level' => 'Bachelor\'s',
                'summary' => 'Gain management skills for hotels, events, tourism and food-service businesses.',
                'duration' => '3 years (typical)',
                'description' => null,
                'careers' => ['Hotel manager', 'Events coordinator', 'Tourism planner'],
                'modules' => ['Hospitality Operations', 'Event Management', 'Revenue Management', 'Customer Experience'],
            ],
            [
                'slug' => 'diploma-tourism-management',
                'title' => 'Diploma of Tourism Management',
                'subject' => 'Hospitality & Tourism',
                'study_level' => 'Diploma',
                'summary' => 'A practical introduction to tourism planning, guiding and destination management.',
                'duration' => '1–2 years (typical)',
                'description' => null,
                'careers' => ['Tour coordinator', 'Travel consultant', 'Destination officer'],
                'modules' => ['Tourism Industry', 'Sustainable Tourism', 'Customer Service'],
            ],
            [
                'slug' => 'bachelor-international-relations',
                'title' => 'Bachelor of International Relations',
                'subject' => 'Social Sciences',
                'study_level' => 'Bachelor\'s',
                'summary' => 'Explore global politics, diplomacy and international development.',
                'duration' => '3–4 years (typical)',
                'description' => null,
                'careers' => ['Policy researcher', 'Program officer', 'Diplomatic assistant'],
                'modules' => ['Global Politics', 'International Law', 'Development Studies', 'Research Methods'],
            ],
            [
                'slug' => 'master-psychology',
                'title' => 'Master of Psychology',
                'subject' => 'Social Sciences',
                'study_level' => 'Master\'s',
                'summary' => 'Develop research and applied skills in human behaviour and mental health.',
                'duration' => '1–2 years (typical)',
                'description' => null,
                'careers' => ['Research assistant', 'Counselling associate', 'HR specialist'],
                'modules' => ['Cognitive Psychology', 'Research Methods', 'Clinical Foundations'],
            ],
            [
                'slug' => 'bachelor-graphic-design',
                'title' => 'Bachelor of Design (Visual Communication)',
                'subject' => 'Arts & Design',
                'study_level' => 'Bachelor\'s',
                'summary' => 'Build a portfolio in branding, typography, motion and digital design.',
                'duration' => '3–4 years (typical)',
                'description' => null,
                'careers' => ['Graphic designer', 'UI designer', 'Art director'],
                'modules' => ['Typography', 'Brand Identity', 'Digital Media', 'Portfolio Studio'],
            ],
            [
                'slug' => 'bachelor-environmental-science',
                'title' => 'Bachelor of Environmental Science',
                'subject' => 'Science',
                'study_level' => 'Bachelor\'s',
                'summary' => 'Study ecosystems, climate and sustainability through fieldwork and laboratory learning.',
                'duration' => '3–4 years (typical)',
                'description' => null,
                'careers' => ['Environmental consultant', 'Conservation officer', 'Sustainability analyst'],
                'modules' => ['Ecology', 'Climate Systems', 'GIS and Mapping', 'Field Methods'],
            ],
            [
                'slug' => 'phd-research-pathway',
                'title' => 'PhD Research Pathway (Multiple Disciplines)',
                'subject' => 'Science',
                'study_level' => 'PhD',
                'summary' => 'A guided pathway to identify supervisors, funding options and research proposals.',
                'duration' => '3–4+ years (typical)',
                'description' => null,
                'careers' => ['Researcher', 'Academic', 'R&D scientist'],
                'modules' => ['Research Proposal', 'Supervisor Matching', 'Thesis'],
            ],
            [
                'slug' => 'foundation-university-pathway',
                'title' => 'Foundation / University Pathway Program',
                'subject' => 'Business & Management',
                'study_level' => 'Foundation',
                'summary' => 'Bridge your current qualifications to a university degree with academic and English preparation.',
                'duration' => '6–12 months (typical)',
                'description' => null,
                'careers' => ['Pathway to undergraduate study'],
                'modules' => ['Academic English', 'Study Skills', 'Subject Foundations'],
            ],
        ];
    }

    /**
     * The sample counselling services.
     *
     * @return array<int, array<string, mixed>>
     */
    private function services(): array
    {
        return [
            [
                'slug' => 'career-counselling',
                'title' => 'Career Counselling',
                'short_description' => 'Clarify your goals and match them with the right study path.',
                'description' => null,
                'intro' => 'Studying abroad is a major decision. Our one-to-one counselling sessions help you connect your interests, strengths and career goals with the right subject areas and destinations.',
                'benefits' => ['Personalised profile review', 'Subject and career-pathway mapping', 'Honest discussion of budget and expectations'],
                'steps' => ['Share your background and interests', 'Explore suitable fields and destinations', 'Receive a written summary of recommended next steps'],
                'image' => 'https://images.pexels.com/photos/8199661/pexels-photo-8199661.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=1000',
            ],
            [
                'slug' => 'university-selection',
                'title' => 'University Selection',
                'short_description' => 'A balanced shortlist built around your profile, not a template.',
                'description' => null,
                'intro' => 'With hundreds of institutions to consider, a focused shortlist saves time and improves your chances of finding a good fit. We compare universities by course content, location, cost and entry requirements.',
                'benefits' => ['Shortlist across ambitious, realistic and safe options', 'Clear comparison of courses and costs', 'Guidance on intakes and deadlines'],
                'steps' => ['Define priorities together', 'Review course and university options', 'Finalise your application list'],
                'image' => 'https://images.pexels.com/photos/7718746/pexels-photo-7718746.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=1000',
            ],
            [
                'slug' => 'application-assistance',
                'title' => 'Application Assistance',
                'short_description' => 'Structured support from documents to submission.',
                'description' => null,
                'intro' => 'A well-prepared application tells your story clearly. Our team helps you gather documents, structure statements of purpose and submit applications accurately and on time.',
                'benefits' => ['Document checklists tailored to each university', 'Feedback on statements and CVs', 'Application tracking and follow-up'],
                'steps' => ['Prepare documents and statements', 'Review and refine each application', 'Submit and monitor progress'],
                'image' => 'https://images.pexels.com/photos/8962373/pexels-photo-8962373.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=1000',
            ],
            [
                'slug' => 'visa-guidance',
                'title' => 'Visa Documentation Guidance',
                'short_description' => 'Understand documentation requirements and prepare with confidence.',
                'description' => null,
                'intro' => 'Visa requirements differ by country and change over time. We help you understand official documentation requirements and organise your paperwork. We do not guarantee visa outcomes, as decisions rest solely with the relevant authorities.',
                'benefits' => ['Up-to-date documentation checklists', 'Support organising financial and academic documents', 'Preparation for common interview topics where applicable'],
                'steps' => ['Review official requirements together', 'Collect and organise documents', 'Final review before you apply'],
                'image' => 'https://images.pexels.com/photos/39356213/pexels-photo-39356213.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=1000',
            ],
            [
                'slug' => 'scholarship-guidance',
                'title' => 'Scholarship Guidance',
                'short_description' => 'Discover funding opportunities that you may be eligible for.',
                'description' => null,
                'intro' => 'Scholarships can ease the cost of study, but each has its own criteria and deadlines. We help you identify potential opportunities and prepare strong, timely applications. Scholarships are never guaranteed.',
                'benefits' => ['Overview of institutional and external funding options', 'Deadline tracking', 'Help preparing essays and supporting material'],
                'steps' => ['Identify scholarships matching your profile', 'Prepare materials and references', 'Apply before deadlines'],
                'image' => 'https://images.pexels.com/photos/8093039/pexels-photo-8093039.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=1000',
            ],
            [
                'slug' => 'pre-departure-support',
                'title' => 'Pre-Departure Support',
                'short_description' => 'Practical preparation so you arrive confident and ready.',
                'description' => null,
                'intro' => 'Before you fly, there is much to organise, from accommodation and travel to budgeting and cultural expectations. Our pre-departure sessions help you land prepared.',
                'benefits' => ['Accommodation and travel planning tips', 'Budgeting and banking basics', 'Cultural orientation and safety information'],
                'steps' => ['Join a pre-departure briefing', 'Complete your readiness checklist', 'Connect with other departing students'],
                'image' => 'https://images.pexels.com/photos/1201995/pexels-photo-1201995.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=1000',
            ],
        ];
    }

    /**
     * The sample student testimonials.
     *
     * @return array<int, array<string, mixed>>
     */
    private function testimonials(): array
    {
        return [
            [
                'name' => 'Aastha Rai',
                'destination' => 'Australia',
                'code' => 'au',
                'university' => 'University of Melbourne',
                'quote' => 'I arrived with a dozen questions and left my first session with a clear plan. The counsellors explained each step so calmly that the whole process felt manageable.',
                'image' => 'https://images.pexels.com/photos/8720868/pexels-photo-8720868.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=800&h=1000',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Sagar Adhikari',
                'destination' => 'Canada',
                'code' => 'ca',
                'university' => 'University of Toronto',
                'quote' => 'What I valued most was honest advice. They compared my options openly, including costs, and never pushed me towards a choice I wasn\'t comfortable with.',
                'image' => 'https://images.pexels.com/photos/20139545/pexels-photo-20139545.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=800&h=1000',
                'is_featured' => false,
                'sort_order' => 2,
            ],
            [
                'name' => 'Nisha Gurung',
                'destination' => 'United Kingdom',
                'code' => 'gb',
                'university' => 'University of Manchester',
                'quote' => 'Help with my personal statement made a real difference. I felt supported at every stage, from document checklists to pre-departure preparation.',
                'image' => 'https://images.pexels.com/photos/29665809/pexels-photo-29665809.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=800&h=1000',
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'name' => 'Prabin Shrestha',
                'destination' => 'Germany',
                'code' => 'de',
                'university' => 'Heidelberg University',
                'quote' => 'Germany felt complicated from home. The team broke down language requirements and paperwork into simple steps I could follow.',
                'image' => 'https://images.pexels.com/photos/15272950/pexels-photo-15272950.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=800&h=1000',
                'is_featured' => false,
                'sort_order' => 4,
            ],
        ];
    }

    /**
     * The sample frequently asked questions.
     *
     * @return array<int, array<string, mixed>>
     */
    private function faqs(): array
    {
        return [
            ['category' => 'General Questions', 'question' => 'What does an education consultancy do?', 'answer' => 'We help students explore study options abroad, shortlist universities, prepare applications and understand documentation requirements. Final decisions on admission and visas are made by universities and government authorities.'],
            ['category' => 'General Questions', 'question' => 'Do you charge for your services?', 'answer' => 'Your initial counselling session is a sample free offering that can be edited. Details of any service fees are shared transparently before you commit to anything.'],
            ['category' => 'General Questions', 'question' => 'How early should I begin planning?', 'answer' => 'Ideally 9–12 months before your intended start date. This leaves time for language tests, documents and applications.'],
            ['category' => 'Study Destinations', 'question' => 'How do I choose the right country?', 'answer' => 'Compare course availability, costs, language requirements, climate and lifestyle. We help you weigh each factor against your own goals.'],
            ['category' => 'Study Destinations', 'question' => 'Can I study in English in non-English-speaking countries?', 'answer' => 'Yes, countries such as Germany, Japan and South Korea offer English-taught programs, though the range is smaller than in English-speaking countries.'],
            ['category' => 'Study Destinations', 'question' => 'Which destination is the most affordable?', 'answer' => 'Costs depend on tuition, city and lifestyle. We provide a comparison sheet during counselling, based on current published information.'],
            ['category' => 'University Applications', 'question' => 'How many universities should I apply to?', 'answer' => 'Most students apply to a balanced list of ambitious, realistic and safe options. The ideal number depends on the destination and course.'],
            ['category' => 'University Applications', 'question' => 'Can you guarantee admission?', 'answer' => 'No. Admission decisions belong to the universities. We help you prepare the strongest application possible.'],
            ['category' => 'University Applications', 'question' => 'What is a statement of purpose?', 'answer' => 'It is a short essay explaining your academic background, goals and why you chose a course and university. We provide feedback on drafts.'],
            ['category' => 'Documentation', 'question' => 'Which documents will I typically need?', 'answer' => 'Commonly requested documents include transcripts, certificates, passport, English-test results, references and a statement of purpose. Requirements differ by university and country.'],
            ['category' => 'Documentation', 'question' => 'Do documents need to be translated?', 'answer' => 'Some countries and institutions request certified translations. We will advise based on the institution\'s current policy.'],
            ['category' => 'Documentation', 'question' => 'How should I organise my documents?', 'answer' => 'We provide a digital checklist and folder structure so you can track what is complete and what is pending.'],
            ['category' => 'Visa Guidance', 'question' => 'Do you guarantee visa approval?', 'answer' => 'No. Visa decisions are made solely by the relevant government authorities. We support you in understanding official requirements and preparing documents accurately.'],
            ['category' => 'Visa Guidance', 'question' => 'Where can I find official visa information?', 'answer' => 'We direct you to the official government websites for each country so that you always see the latest requirements.'],
            ['category' => 'Visa Guidance', 'question' => 'Will you help me prepare for a visa interview?', 'answer' => 'Where an interview is part of the process, we can share general preparation tips. We cannot predict questions or outcomes.'],
            ['category' => 'Consultation', 'question' => 'How do I book a consultation?', 'answer' => 'Use the Book a Consultation page to share your preferences. Our team will receive your request and contact you to arrange a time.'],
            ['category' => 'Consultation', 'question' => 'Can I meet online?', 'answer' => 'Yes. You can choose between in-person and online consultation types when you submit a request.'],
            ['category' => 'Consultation', 'question' => 'What should I bring to my first session?', 'answer' => 'Bring your latest transcripts, any English-test results and a list of questions. It is fine if you don\'t have everything yet.'],
        ];
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->destinations() as $destination) {
            Destination::query()->updateOrCreate(
                ['slug' => $destination['slug']],
                [
                    'name' => $destination['name'],
                    'country_code' => $destination['country_code'],
                    'region' => $destination['region'],
                    'tagline' => $destination['tagline'],
                    'summary' => $destination['summary'],
                    'description' => $destination['description'],
                    'image' => $destination['image'],
                    'hero_image' => $destination['hero_image'],
                    'image_alt' => $destination['image_alt'],
                    'fields' => $destination['fields'],
                    'intro' => $destination['intro'],
                    'why' => $destination['why'],
                    'admission' => $destination['admission'],
                    'student_life' => $destination['student_life'],
                    'quick_facts' => $destination['quick_facts'],
                    'faqs' => $destination['faqs'],
                    'status' => 'active',
                ],
            );
        }

        $destinationIds = Destination::query()->pluck('id', 'slug');

        foreach ($this->universities() as $university) {
            $destination = $destinationIds[$university['destination_slug']] ?? null;

            University::query()->updateOrCreate(
                ['slug' => $university['slug']],
                [
                    'destination_id' => $destination,
                    'name' => $university['name'],
                    'country' => $university['country'],
                    'code' => $university['code'],
                    'city' => $university['city'],
                    'university_type' => $university['university_type'],
                    'image' => $university['image'],
                    'image_caption' => $university['image_caption'],
                    'overview' => $university['overview'],
                    'levels' => $university['levels'],
                    'fields' => $university['fields'],
                    'programs' => $university['programs'],
                    'admission' => $university['admission'],
                    'location' => $university['location'],
                    'gallery' => $university['gallery'],
                    'status' => 'active',
                ],
            );
        }

        foreach ($this->courses() as $course) {
            $record = Course::query()->updateOrCreate(
                ['slug' => $course['slug']],
                [
                    'title' => $course['title'],
                    'subject' => $course['subject'],
                    'study_level' => $course['study_level'],
                    'summary' => $course['summary'],
                    'duration' => $course['duration'],
                    'description' => $course['description'],
                    'careers' => $course['careers'],
                    'modules' => $course['modules'],
                    'status' => 'active',
                ],
            );

            $courseDestinations = [
                'bachelor-business-administration' => ['australia', 'canada', 'uk', 'usa'],
                'master-business-administration' => ['uk', 'usa', 'canada', 'germany'],
                'bachelor-computer-science' => ['australia', 'canada', 'usa', 'uk', 'germany'],
                'master-data-science' => ['australia', 'canada', 'uk', 'germany', 'usa'],
                'diploma-information-technology' => ['australia', 'new-zealand', 'canada'],
                'bachelor-civil-engineering' => ['australia', 'canada', 'uk', 'germany', 'japan'],
                'master-mechanical-engineering' => ['germany', 'japan', 'south-korea', 'usa'],
                'bachelor-nursing' => ['australia', 'new-zealand', 'canada', 'uk'],
                'master-public-health' => ['uk', 'usa', 'australia', 'canada'],
                'bachelor-hospitality-management' => ['australia', 'new-zealand', 'uk', 'canada'],
                'diploma-tourism-management' => ['new-zealand', 'australia', 'canada'],
                'bachelor-international-relations' => ['uk', 'usa', 'japan', 'south-korea', 'germany'],
                'master-psychology' => ['uk', 'canada', 'australia', 'germany'],
                'bachelor-graphic-design' => ['uk', 'japan', 'south-korea', 'australia'],
                'bachelor-environmental-science' => ['new-zealand', 'australia', 'canada', 'germany'],
                'phd-research-pathway' => ['germany', 'uk', 'usa', 'japan', 'south-korea'],
                'foundation-university-pathway' => ['australia', 'uk', 'new-zealand', 'canada'],
            ];

            $courseDestinationIds = collect($courseDestinations[$course['slug']] ?? [])
                ->filter(fn (string $destinationSlug) => $destinationIds->has($destinationSlug))
                ->values()
                ->mapWithKeys(fn (string $destinationSlug, int $index) => [
                    $destinationIds[$destinationSlug] => ['sort_order' => $index],
                ])
                ->all();

            $record->destinations()->sync($courseDestinationIds);
        }

        foreach ($this->services() as $service) {
            Service::query()->updateOrCreate(
                ['slug' => $service['slug']],
                [
                    'title' => $service['title'],
                    'short_description' => $service['short_description'],
                    'description' => $service['description'],
                    'intro' => $service['intro'],
                    'benefits' => $service['benefits'],
                    'steps' => $service['steps'],
                    'image' => $service['image'],
                    'status' => 'active',
                ],
            );
        }

        foreach ($this->testimonials() as $testimonial) {
            Testimonial::query()->updateOrCreate(
                ['name' => $testimonial['name'], 'university' => $testimonial['university']],
                $testimonial + ['status' => 'active'],
            );
        }

        foreach ($this->faqs() as $faq) {
            Faq::query()->updateOrCreate(
                ['question' => $faq['question']],
                [
                    'answer' => $faq['answer'],
                    'category' => $faq['category'],
                    'sort_order' => $faq['sort_order'] ?? 0,
                    'status' => 'active',
                ],
            );
        }

        $this->call([
            SiteSettingSeeder::class,
            TestPrepSeeder::class,
            ScholarshipSeeder::class,
            DocumentRequirementSeeder::class,
            ExplorerFieldsSeeder::class,
        ]);
    }
}
