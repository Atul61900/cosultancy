<?php

namespace App\Http\Requests;

use App\Models\Course;
use App\Models\Destination;
use App\Models\DocumentRequirement;
use App\Models\Faq;
use App\Models\Scholarship;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\University;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Shared validation, upload and view metadata for admin-managed resources.
 */
class AdminInputProcessor
{
    /**
     * @var array<string, array<string, mixed>>
     */
    private const RESOURCES = [
        'destinations' => [
            'title' => 'Destinations',
            'model' => Destination::class,
            'storeRequest' => StoreDestinationRequest::class,
            'table' => 'destinations',
            'orderBy' => 'name',
            'jsonFields' => ['fields', 'intro', 'why', 'admission', 'student_life', 'quick_facts', 'cities', 'faqs'],
            'imageFields' => ['image', 'hero_image'],
            'columns' => ['name' => 'Name', 'slug' => 'Slug', 'region' => 'Region', 'status' => 'Status'],
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'required' => true],
                ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'required' => true, 'help' => 'Lowercase URL slug, e.g. australia.'],
                ['name' => 'country_code', 'label' => 'Country code', 'type' => 'text', 'required' => true],
                ['name' => 'region', 'label' => 'Region', 'type' => 'text', 'required' => true],
                ['name' => 'tagline', 'label' => 'Tagline', 'type' => 'text', 'required' => true],
                ['name' => 'summary', 'label' => 'Summary', 'type' => 'textarea', 'required' => true],
                ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                ['name' => 'image', 'label' => 'Card image', 'type' => 'file', 'required' => true],
                ['name' => 'hero_image', 'label' => 'Hero image', 'type' => 'file', 'required' => true],
                ['name' => 'image_alt', 'label' => 'Image alt text', 'type' => 'text', 'required' => true],
                ['name' => 'fields', 'label' => 'Study fields', 'type' => 'json', 'help' => 'JSON array of study fields.'],
                ['name' => 'intro', 'label' => 'Intro paragraphs', 'type' => 'json', 'help' => 'JSON array of paragraphs.'],
                ['name' => 'why', 'label' => 'Why study here', 'type' => 'json', 'help' => 'JSON array of {"title": "...", "text": "..."} objects.'],
                ['name' => 'admission', 'label' => 'Admission notes', 'type' => 'json', 'help' => 'JSON array of strings.'],
                ['name' => 'student_life', 'label' => 'Student life', 'type' => 'json', 'help' => 'JSON object with text and points.'],
                ['name' => 'quick_facts', 'label' => 'Quick facts', 'type' => 'json', 'help' => 'JSON array of {"label": "...", "value": "..."} objects.'],
                ['name' => 'tuition_fees', 'label' => 'Average annual tuition', 'type' => 'text', 'help' => 'e.g. "AUD 20,000–35,000 per year".'],
                ['name' => 'living_expenses', 'label' => 'Estimated living expenses', 'type' => 'text', 'help' => 'e.g. "AUD 18,000–25,000 per year".'],
                ['name' => 'language_requirements', 'label' => 'Language requirements', 'type' => 'textarea', 'help' => 'IELTS / PTE / TOEFL score guidance.'],
                ['name' => 'cities', 'label' => 'Popular cities', 'type' => 'json', 'help' => 'JSON array of city names.'],
                ['name' => 'faqs', 'label' => 'Destination FAQs', 'type' => 'json', 'help' => 'JSON array of {"q": "...", "a": "..."} objects.'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'draft' => 'Draft'], 'required' => true],
            ],
        ],
        'universities' => [
            'title' => 'Universities',
            'model' => University::class,
            'storeRequest' => StoreUniversityRequest::class,
            'table' => 'universities',
            'orderBy' => 'name',
            'jsonFields' => ['levels', 'fields', 'programs', 'admission', 'gallery'],
            'imageFields' => ['image'],
            'columns' => ['name' => 'Name', 'destination.name' => 'Destination', 'city' => 'City', 'status' => 'Status'],
            'fields' => [
                ['name' => 'destination_id', 'label' => 'Destination', 'type' => 'select', 'optionsFrom' => 'destinations', 'required' => true],
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'required' => true],
                ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'required' => true],
                ['name' => 'country', 'label' => 'Country', 'type' => 'text', 'required' => true],
                ['name' => 'code', 'label' => 'Country code', 'type' => 'text', 'required' => true],
                ['name' => 'city', 'label' => 'City', 'type' => 'text', 'required' => true],
                ['name' => 'university_type', 'label' => 'Type', 'type' => 'select', 'options' => ['Public' => 'Public', 'Private' => 'Private'], 'required' => true],
                ['name' => 'image', 'label' => 'Image', 'type' => 'file', 'required' => true],
                ['name' => 'image_caption', 'label' => 'Image caption', 'type' => 'text'],
                ['name' => 'overview', 'label' => 'Overview', 'type' => 'textarea'],
                ['name' => 'levels', 'label' => 'Study levels', 'type' => 'json', 'help' => 'JSON array of study levels.'],
                ['name' => 'fields', 'label' => 'Study fields', 'type' => 'json', 'help' => 'JSON array of study fields.'],
                ['name' => 'programs', 'label' => 'Programs', 'type' => 'json', 'help' => 'JSON array of program names.'],
                ['name' => 'tuition_fee', 'label' => 'Tuition fee', 'type' => 'text', 'help' => 'e.g. "AUD 30,000 per year".'],
                ['name' => 'admission', 'label' => 'Admission notes', 'type' => 'json', 'help' => 'JSON array of strings.'],
                ['name' => 'location', 'label' => 'Location', 'type' => 'text'],
                ['name' => 'gallery', 'label' => 'Gallery URLs', 'type' => 'json', 'help' => 'JSON array of image URLs.'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'draft' => 'Draft'], 'required' => true],
            ],
        ],
        'courses' => [
            'title' => 'Courses',
            'model' => Course::class,
            'storeRequest' => StoreCourseRequest::class,
            'table' => 'courses',
            'orderBy' => 'title',
            'jsonFields' => ['careers', 'modules'],
            'imageFields' => [],
            'columns' => ['title' => 'Title', 'subject' => 'Subject', 'study_level' => 'Level', 'status' => 'Status'],
            'fields' => [
                ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
                ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'required' => true],
                ['name' => 'subject', 'label' => 'Subject', 'type' => 'text', 'required' => true],
                ['name' => 'study_level', 'label' => 'Study level', 'type' => 'select', 'options' => [
                    'Foundation' => 'Foundation', 'Diploma' => 'Diploma', "Bachelor's" => "Bachelor's", "Master's" => "Master's", 'PhD' => 'PhD',
                ], 'required' => true],
                ['name' => 'summary', 'label' => 'Summary', 'type' => 'textarea', 'required' => true],
                ['name' => 'duration', 'label' => 'Duration', 'type' => 'text', 'required' => true],
                ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                ['name' => 'careers', 'label' => 'Careers', 'type' => 'json', 'help' => 'JSON array of career outcomes.'],
                ['name' => 'modules', 'label' => 'Modules', 'type' => 'json', 'help' => 'JSON array of module names.'],
                ['name' => 'destinations', 'label' => 'Destinations', 'type' => 'multiselect', 'optionsFrom' => 'destinations', 'help' => 'Hold Ctrl/Cmd to select several.'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'draft' => 'Draft'], 'required' => true],
            ],
        ],
        'services' => [
            'title' => 'Services',
            'model' => Service::class,
            'storeRequest' => StoreServiceRequest::class,
            'table' => 'services',
            'orderBy' => 'title',
            'jsonFields' => ['benefits', 'steps'],
            'imageFields' => ['image'],
            'columns' => ['title' => 'Title', 'slug' => 'Slug', 'status' => 'Status'],
            'fields' => [
                ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
                ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'required' => true],
                ['name' => 'short_description', 'label' => 'Short description', 'type' => 'textarea', 'required' => true],
                ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                ['name' => 'intro', 'label' => 'Intro', 'type' => 'textarea'],
                ['name' => 'benefits', 'label' => 'Benefits', 'type' => 'json', 'help' => 'JSON array of benefits.'],
                ['name' => 'steps', 'label' => 'Steps', 'type' => 'json', 'help' => 'JSON array of steps.'],
                ['name' => 'image', 'label' => 'Image', 'type' => 'file', 'required' => true],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'draft' => 'Draft'], 'required' => true],
            ],
        ],
        'testimonials' => [
            'title' => 'Testimonials',
            'model' => Testimonial::class,
            'storeRequest' => StoreTestimonialRequest::class,
            'table' => 'testimonials',
            'orderBy' => 'sort_order',
            'jsonFields' => [],
            'imageFields' => ['image'],
            'columns' => ['name' => 'Student', 'university' => 'University', 'status' => 'Status', 'sort_order' => 'Order'],
            'fields' => [
                ['name' => 'name', 'label' => 'Student name', 'type' => 'text', 'required' => true],
                ['name' => 'destination', 'label' => 'Destination', 'type' => 'text'],
                ['name' => 'code', 'label' => 'Country flag', 'type' => 'select', 'options' => [
                    '' => 'No flag',
                    'au' => 'Australia',
                    'gb' => 'United Kingdom',
                    'us' => 'United States',
                    'ca' => 'Canada',
                    'nz' => 'New Zealand',
                    'jp' => 'Japan',
                    'kr' => 'South Korea',
                    'de' => 'Germany',
                    'np' => 'Nepal',
                ], 'help' => 'Shown as a flag next to the testimonial on the website.'],
                ['name' => 'university', 'label' => 'University', 'type' => 'text'],
                ['name' => 'quote', 'label' => 'Quote', 'type' => 'textarea', 'required' => true],
                ['name' => 'image', 'label' => 'Image', 'type' => 'file', 'required' => true],
                ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'checkbox'],
                ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'required' => true],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'draft' => 'Draft'], 'required' => true],
            ],
        ],
        'faqs' => [
            'title' => 'FAQs',
            'model' => Faq::class,
            'storeRequest' => StoreFaqRequest::class,
            'table' => 'faqs',
            'orderBy' => 'sort_order',
            'jsonFields' => [],
            'imageFields' => [],
            'columns' => ['category' => 'Category', 'question' => 'Question', 'status' => 'Status', 'sort_order' => 'Order'],
            'fields' => [
                ['name' => 'category', 'label' => 'Category', 'type' => 'text', 'required' => true],
                ['name' => 'question', 'label' => 'Question', 'type' => 'text', 'required' => true],
                ['name' => 'answer', 'label' => 'Answer', 'type' => 'textarea', 'required' => true],
                ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'required' => true],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'draft' => 'Draft'], 'required' => true],
            ],
        ],
        'document_requirements' => [
            'title' => 'Document Requirements',
            'model' => DocumentRequirement::class,
            'storeRequest' => StoreDocumentRequirementRequest::class,
            'table' => 'document_requirements',
            'orderBy' => 'country',
            'jsonFields' => ['documents'],
            'imageFields' => [],
            'columns' => ['country' => 'Country', 'study_level' => 'Level', 'status' => 'Status'],
            'fields' => [
                ['name' => 'country', 'label' => 'Country (slug)', 'type' => 'text', 'required' => true, 'help' => 'Destination slug, e.g. australia.'],
                ['name' => 'study_level', 'label' => 'Study level', 'type' => 'select', 'options' => ['Foundation' => 'Foundation', 'Diploma' => 'Diploma', "Bachelor's" => "Bachelor's", "Master's" => "Master's", 'PhD' => 'PhD'], 'required' => true],
                ['name' => 'documents', 'label' => 'Documents (JSON)', 'type' => 'json', 'required' => true, 'help' => 'JSON array of objects: [{"name":"Passport","description":"...","required":true}].'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'draft' => 'Draft'], 'required' => true],
            ],
        ],
        'scholarships' => [
            'title' => 'Scholarships',
            'model' => Scholarship::class,
            'storeRequest' => StoreScholarshipRequest::class,
            'table' => 'scholarships',
            'orderBy' => 'sort_order',
            'jsonFields' => [],
            'imageFields' => [],
            'columns' => ['title' => 'Title', 'provider' => 'Provider', 'country' => 'Country', 'study_level' => 'Level', 'status' => 'Status'],
            'fields' => [
                ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
                ['name' => 'provider', 'label' => 'Provider / funder', 'type' => 'text', 'required' => true],
                ['name' => 'country', 'label' => 'Country (slug)', 'type' => 'text', 'required' => true],
                ['name' => 'study_level', 'label' => 'Study level', 'type' => 'select', 'options' => ['Foundation' => 'Foundation', 'Diploma' => 'Diploma', "Bachelor's" => "Bachelor's", "Master's" => "Master's", 'PhD' => 'PhD', 'Any' => 'Any'], 'required' => true],
                ['name' => 'subject', 'label' => 'Subject (or Any)', 'type' => 'text', 'required' => false],
                ['name' => 'min_grade_percentage', 'label' => 'Minimum grade (%)', 'type' => 'number', 'required' => false, 'help' => 'Leave blank if no grade threshold.'],
                ['name' => 'eligibility', 'label' => 'Eligibility criteria', 'type' => 'textarea', 'required' => true],
                ['name' => 'benefits', 'label' => 'Benefits', 'type' => 'textarea', 'required' => false],
                ['name' => 'application_deadline', 'label' => 'Application deadline', 'type' => 'text', 'required' => false],
                ['name' => 'official_link', 'label' => 'Official link', 'type' => 'text', 'required' => true],
                ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'required' => true],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'draft' => 'Draft'], 'required' => true],
            ],
        ],
        'users' => [
            'title' => 'Users',
            'model' => User::class,
            'storeRequest' => StoreUserRequest::class,
            'table' => 'users',
            'orderBy' => 'name',
            'jsonFields' => [],
            'imageFields' => [],
            'columns' => ['name' => 'Name', 'email' => 'Email', 'role' => 'Role', 'interested_country' => 'Country of interest'],
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'required' => true],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
                ['name' => 'phone', 'label' => 'Phone', 'type' => 'text'],
                ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'help' => 'Minimum 8 characters. Leave blank when editing to keep the current password.'],
                ['name' => 'role', 'label' => 'Role', 'type' => 'select', 'options' => ['student' => 'Student', 'admin' => 'Administrator'], 'required' => true],
                ['name' => 'interested_country', 'label' => 'Country of interest', 'type' => 'text'],
            ],
        ],
    ];

    /**
     * @return list<string>
     */
    public static function resources(): array
    {
        return array_keys(self::RESOURCES);
    }

    /**
     * @return array<string, mixed>
     */
    public static function config(string $resource): array
    {
        if (! isset(self::RESOURCES[$resource])) {
            abort(404);
        }

        return self::RESOURCES[$resource];
    }

    /**
     * @return array<string, mixed>
     */
    public static function viewConfig(string $resource): array
    {
        $config = self::config($resource);

        return [
            'resource' => $resource,
            'title' => $config['title'],
            'columns' => $config['columns'],
            'fields' => $config['fields'],
            'orderBy' => $config['orderBy'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function rules(string $resource, bool $updating = false, mixed $ignore = null): array
    {
        $config = self::config($resource);
        $requestClass = $config['storeRequest'];
        $rules = (new $requestClass)->rules();

        if ($updating) {
            if (isset($rules['slug'])) {
                $rules['slug'] = [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique($config['table'], 'slug')->ignore($ignore),
                ];
            }

            if ($resource === 'users') {
                $rules['email'] = [
                    'required',
                    'string',
                    'email:filter',
                    'max:255',
                    Rule::unique('users', 'email')->ignore($ignore),
                ];
                $rules['password'] = ['nullable', 'string', 'min:8', Password::default()];
            }
        }

        return $rules;
    }

    /**
     * Store uploaded images and decode JSON textareas before validation.
     *
     * @param  list<string>  $jsonFields
     * @param  list<string>  $imageFields
     */
    public static function normalizeRequest(Request $request, array $jsonFields, array $imageFields): void
    {
        foreach ($imageFields as $field) {
            if (! $request->hasFile($field)) {
                continue;
            }

            Validator::make(
                [$field => $request->file($field)],
                [$field => [
                    'required',
                    'file',
                    'mimes:jpg,jpeg,png,webp',
                    // The extension rule stops a file whose contents claim to be
                    // an image from being stored under an executable extension.
                    'extensions:jpg,jpeg,png,webp',
                    'max:2048',
                ]],
            )->validate();

            $path = Storage::disk('public')->putFile('uploads/'.Str::slug($field), $request->file($field));
            $request->merge([$field => url(Storage::disk('public')->url($path))]);
        }

        foreach ($jsonFields as $field) {
            $value = $request->input($field);

            if (! is_string($value)) {
                continue;
            }

            $trimmed = trim($value);

            if ($trimmed === '') {
                $request->merge([$field => []]);

                continue;
            }

            $decoded = json_decode($trimmed, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $request->merge([$field => $decoded]);
            }
        }
    }

    /**
     * Apply resource-specific casts after validation.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function prepareData(array $data, string $resource, bool $updating = false): array
    {
        if ($resource === 'testimonials' || $resource === 'faqs') {
            if (array_key_exists('is_featured', $data)) {
                $data['is_featured'] = (bool) $data['is_featured'];
            }

            if (array_key_exists('sort_order', $data)) {
                $data['sort_order'] = (int) $data['sort_order'];
            }
        }

        if ($resource === 'users') {
            if (empty($data['password'])) {
                unset($data['password']);
            } else {
                $data['password'] = Hash::make($data['password']);
            }
        }

        return $data;
    }

    /**
     * Preserve the submitted destination order in the pivot table.
     *
     * @param  array<int, mixed>  $destinationIds
     * @return array<int, array<string, int>>
     */
    public static function orderedDestinationIds(array $destinationIds): array
    {
        return collect($destinationIds)
            ->filter(fn (mixed $id) => is_numeric($id))
            ->values()
            ->mapWithKeys(fn (mixed $id, int $index) => [
                (int) $id => ['sort_order' => $index],
            ])
            ->all();
    }
}
