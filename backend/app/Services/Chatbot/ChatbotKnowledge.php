<?php

namespace App\Services\Chatbot;

use App\Models\Course;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\University;

class ChatbotKnowledge
{
    /**
     * Words too common to identify what a question is about.
     *
     * @var list<string>
     */
    private const STOPWORDS = [
        'the', 'and', 'for', 'you', 'your', 'with', 'what', 'how', 'can', 'does',
        'are', 'is', 'do', 'to', 'of', 'in', 'on', 'my', 'we', 'about', 'me',
        'it', 'this', 'that', 'there', 'any', 'which', 'where', 'when', 'who',
        'why', 'will', 'be', 'should', 'would', 'could', 'from', 'at', 'by',
        'or', 'if', 'have', 'get', 'want', 'know', 'help', 'much', 'many',
        'best', 'good',
    ];

    public function __construct(
        protected Faq $faqs,
        protected Service $services,
        protected Destination $destinations,
        protected University $universities,
        protected Course $courses,
    ) {}

    /**
     * The centralized knowledge base the AI assistant answers from.
     *
     * @return array<string, mixed>
     */
    public function context(): array
    {
        $services = $this->services
            ->query()
            ->where('status', 'active')
            ->orderBy('id')
            ->get();

        $faqs = $this->faqs
            ->query()
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $destinations = $this->destinations
            ->query()
            ->where('status', 'active')
            ->orderBy('id')
            ->get();

        $universities = $this->universities
            ->query()
            ->where('status', 'active')
            ->orderBy('id')
            ->get();

        $courses = $this->courses
            ->query()
            ->where('status', 'active')
            ->orderBy('id')
            ->get();

        $site = SiteSetting::current();

        return [
            'assistant' => [
                'name' => 'the '.$site->name.' assistant',
                'tone' => 'Friendly, calm and professional. Answers are concise but complete.',
            ],
            'business' => [
                'name' => $site->name,
                'tagline' => $site->tagline,
                'description' => $site->description,
                'services' => $services->map(fn (Service $service) => [
                    'slug' => $service->slug,
                    'title' => $service->title,
                    'short' => $service->short_description,
                    'intro' => $service->intro,
                    'benefits' => $service->benefits,
                    'steps' => $service->steps,
                ])->values()->all(),
            ],
            'study_destinations' => $destinations->map(fn (Destination $destination) => [
                'slug' => $destination->slug,
                'name' => $destination->name,
                'region' => $destination->region,
                'tagline' => $destination->tagline,
                'fields' => $destination->fields,
                'quick_facts' => $destination->quick_facts,
                'admission_requirements' => $destination->admission,
            ])->values()->all(),
            'universities' => $universities->map(fn (University $university) => [
                'slug' => $university->slug,
                'name' => $university->name,
                'country' => $university->country,
                'city' => $university->city,
                'type' => $university->university_type,
                'levels' => $university->levels,
                'fields' => $university->fields,
            ])->values()->all(),
            'courses' => $courses->map(fn (Course $course) => [
                'slug' => $course->slug,
                'title' => $course->title,
                'subject' => $course->subject,
                'level' => $course->study_level,
                'duration' => $course->duration,
                'summary' => $course->summary,
            ])->values()->all(),
            'faqs' => $faqs->map(fn (Faq $faq) => [
                'q' => $faq->question,
                'a' => $faq->answer,
                'category' => $faq->category,
            ])->values()->all(),
            'booking' => [
                'procedure' => 'Visitors submit their preferences through the Book a Consultation page. The team receives the request and contacts the student to arrange a time.',
                'options' => ['In-person consultation', 'Online consultation'],
                'first_session' => 'Bring your latest transcripts, any English-test results and a list of questions. It is fine if you do not have everything yet.',
            ],
            'pricing' => [
                'initial_counselling' => 'The initial counselling session is a sample free offering that can be edited. Details of any service fees are shared transparently before you commit to anything.',
            ],
            'contact' => [
                'email' => $site->email,
                'phone' => $site->phone,
                'mobile' => $site->mobile,
                'address' => $site->address,
                'website' => $site->website,
                'opening_status' => $site->opening_status,
                'rating' => $site->rating_label,
            ],
            'policies' => [
                'admission_outcome' => 'Admission decisions are made solely by universities.',
                'visa_outcome' => 'Visa decisions are made solely by government authorities.',
                'scholarship_outcome' => 'Scholarship decisions are made by the offering institutions.',
            ],
            'disclaimer' => 'Admission, scholarship and visa decisions are made by the relevant universities and authorities.',
        ];
    }

    /**
     * Best-effort answer from the help centre.
     *
     * Used when the AI provider is not configured, is failing or cannot be
     * reached, so the assistant still replies with something useful instead of
     * going silent.
     */
    public function search(string $question): ?string
    {
        $terms = $this->terms($question);

        if ($terms === []) {
            return null;
        }

        $bestAnswer = null;
        $bestScore = 0;

        foreach ($this->faqs->query()->active()->get(['question', 'answer']) as $faq) {
            $score = $this->scoreFaq($terms, (string) $faq->question, (string) $faq->answer);

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestAnswer = (string) $faq->answer;
            }
        }

        // Require a genuine overlap so an unrelated question is never answered
        // with a random FAQ.
        return $bestScore >= 2 ? $bestAnswer : null;
    }

    /**
     * Reduce a sentence to its meaningful, lowercase words. A light plural
     * stemmer keeps "scholarships" and "scholarship" from being treated as two
     * unrelated words.
     *
     * @return list<string>
     */
    private function terms(string $text): array
    {
        $words = preg_split('/[^a-z0-9]+/', strtolower($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $words = array_map(
            fn (string $word): string => strlen($word) > 4 && str_ends_with($word, 's') && ! str_ends_with($word, 'ss')
                ? substr($word, 0, -1)
                : $word,
            $words,
        );

        return array_values(array_unique(array_filter(
            $words,
            fn (string $word): bool => strlen($word) > 2 && ! in_array($word, self::STOPWORDS, true),
        )));
    }

    /**
     * Score how well an FAQ entry answers the question: a word from the FAQ's
     * question is a stronger signal than one that only appears in its answer.
     *
     * @param  list<string>  $terms
     */
    private function scoreFaq(array $terms, string $question, string $answer): int
    {
        $questionTerms = $this->terms($question);
        $answerText = strtolower($answer);
        $score = 0;

        foreach ($terms as $term) {
            if (in_array($term, $questionTerms, true)) {
                $score += 2;
            } elseif (str_contains($answerText, $term)) {
                $score += 1;
            }
        }

        return $score;
    }
}
