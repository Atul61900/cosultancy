<?php

namespace Tests\Feature;

use App\Models\AcademicProfile;
use App\Models\Application;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubmissionApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_submit_a_booking(): void
    {
        $this->postJson('/api/bookings', $this->bookingPayload())
            ->assertUnauthorized();
    }

    public function test_booking_requires_a_submitted_academic_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/bookings', $this->bookingPayload())
            ->assertStatus(422)
            ->assertJsonValidationErrors('academic_profile')
            ->assertJsonPath('errors.academic_profile.0', 'Complete your academic requirement form before booking a consultation.');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booking_requires_every_required_academic_detail(): void
    {
        $user = User::factory()->create();

        AcademicProfile::query()->create([
            'user_id' => $user->id,
            'education_level' => 'SEE',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/bookings', $this->bookingPayload())
            ->assertStatus(422)
            ->assertJsonValidationErrors('academic_profile');

        $this->assertStringContainsString(
            'School / college / university name',
            (string) $response->json('errors.academic_profile.0'),
        );
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_authenticated_student_booking_is_linked_to_their_account(): void
    {
        $user = User::factory()->create();
        $this->completeProfile($user);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/bookings', $this->bookingPayload())
            ->assertCreated();

        $this->assertDatabaseHas('bookings', [
            'email' => 'student@example.test',
            'user_id' => $user->id,
        ]);
    }

    public function test_booking_validation_errors_are_returned(): void
    {
        $user = User::factory()->create();
        $this->completeProfile($user);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/bookings', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['full_name', 'email', 'preferred_date', 'consultation_type']);
    }

    public function test_booking_eligibility_reports_a_missing_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/me/booking-eligibility')
            ->assertOk()
            ->assertJsonPath('can_book', false)
            ->assertJsonPath('reason', 'profile_missing')
            ->assertJsonPath('missing', []);
    }

    public function test_booking_eligibility_lists_required_details_that_are_missing(): void
    {
        $user = User::factory()->create();

        AcademicProfile::query()->create([
            'user_id' => $user->id,
            'education_level' => 'SEE',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/me/booking-eligibility')
            ->assertOk()
            ->assertJsonPath('can_book', false)
            ->assertJsonPath('reason', 'profile_incomplete');

        $keys = array_column($response->json('missing'), 'key');
        $this->assertContains('institution_name', $keys);
        $this->assertContains('graduation_year', $keys);
        $this->assertContains('preferred_country', $keys);
        $this->assertContains('desired_degree_level', $keys);
        $this->assertNotContains('course_major', $keys);
    }

    public function test_booking_eligibility_allows_a_completed_profile(): void
    {
        $user = User::factory()->create();
        $this->completeProfile($user);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/me/booking-eligibility')
            ->assertOk()
            ->assertJsonPath('can_book', true)
            ->assertJsonPath('reason', null)
            ->assertJsonPath('missing', []);
    }

    public function test_guest_can_submit_a_contact_enquiry(): void
    {
        $this->postJson('/api/contact', [
            'name' => 'Test Visitor',
            'email' => 'visitor@example.test',
            'phone' => '9840000000',
            'subject' => 'Course enquiry',
            'message' => 'Please send me more information about IT courses.',
        ])->assertCreated()->assertJsonPath('status', 'new');

        $this->assertDatabaseHas('contact_enquiries', ['email' => 'visitor@example.test']);
    }

    public function test_contact_validation_errors_are_returned(): void
    {
        $this->postJson('/api/contact', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);
    }

    public function test_internal_staff_notes_are_never_returned_to_students(): void
    {
        $student = User::factory()->create();

        Booking::factory()->create([
            'user_id' => $student->id,
            'admin_notes' => 'Internal: discuss the study gap before the visa file.',
        ]);

        Application::query()->create([
            'user_id' => $student->id,
            'destination_slug' => 'australia',
            'status' => Application::STATUS_UNDER_REVIEW,
            'admin_notes' => 'Internal: shortlist Monash for the February intake.',
        ]);

        $bookings = $this->actingAs($student, 'sanctum')
            ->getJson('/api/me/bookings')
            ->assertOk();

        $bookings->assertJsonMissingPath('0.admin_notes');
        $this->assertStringNotContainsString(
            'Internal: discuss the study gap before the visa file.',
            (string) $bookings->getContent(),
        );

        $applications = $this->actingAs($student, 'sanctum')
            ->getJson('/api/me/applications')
            ->assertOk();

        $applications->assertJsonMissingPath('0.admin_notes');
        $this->assertStringNotContainsString(
            'Internal: shortlist Monash for the February intake.',
            (string) $applications->getContent(),
        );
    }

    /**
     * @return array<string, string>
     */
    private function bookingPayload(): array
    {
        return [
            'full_name' => 'Test Student',
            'email' => 'student@example.test',
            'phone' => '9840000000',
            'interested_country' => 'australia',
            'study_level' => 'Bachelor\'s',
            'preferred_field' => 'Information Technology',
            'preferred_date' => now()->addDays(5)->toDateString(),
            'preferred_time' => '10:00 AM',
            'consultation_type' => 'In-person',
            'message' => 'I would like advice on IT courses.',
        ];
    }

    /**
     * Create the academic requirement form a student must submit before they can
     * book a consultation.
     */
    private function completeProfile(User $user): AcademicProfile
    {
        return AcademicProfile::query()->create([
            'user_id' => $user->id,
            'education_level' => 'SEE',
            'see_gpa' => 3.5,
            'institution_name' => 'Kathmandu Model School',
            'graduation_year' => 2024,
            'english_test_status' => AcademicProfile::ENGLISH_TEST_NOT_TAKEN,
            'preferred_country' => 'Australia',
            'desired_degree_level' => "Bachelor's",
            'status' => AcademicProfile::STATUS_PENDING_REVIEW,
        ]);
    }

    public function test_booking_slots_endpoint_lists_available_times(): void
    {
        $date = now()->addDays(5)->toDateString();

        $response = $this->getJson('/api/bookings/slots?date='.$date)->assertOk();

        $this->assertSame($date, $response->json('date'));
        $this->assertNotEmpty($response->json('slots'));
        $this->assertContains('10:00 AM', array_column($response->json('slots'), 'time'));
    }

    public function test_booked_slot_is_reported_unavailable(): void
    {
        $date = now()->addDays(5)->toDateString();
        Booking::factory()->create([
            'preferred_date' => $date,
            'preferred_time' => '10:00 AM',
            'status' => Booking::STATUS_PENDING,
        ]);

        $response = $this->getJson('/api/bookings/slots?date='.$date)->assertOk();
        $slot = collect($response->json('slots'))->firstWhere('time', '10:00 AM');
        $this->assertFalse($slot['available']);

        $other = collect($response->json('slots'))->firstWhere('time', '11:00 AM');
        $this->assertTrue($other['available']);
    }

    public function test_cancelled_booking_frees_its_slot(): void
    {
        $date = now()->addDays(5)->toDateString();
        Booking::factory()->create([
            'preferred_date' => $date,
            'preferred_time' => '10:00 AM',
            'status' => Booking::STATUS_CANCELLED,
        ]);

        $response = $this->getJson('/api/bookings/slots?date='.$date)->assertOk();
        $slot = collect($response->json('slots'))->firstWhere('time', '10:00 AM');
        $this->assertTrue($slot['available']);
    }

    public function test_booking_slots_endpoint_requires_a_valid_date(): void
    {
        $this->getJson('/api/bookings/slots')->assertStatus(422);
        $this->getJson('/api/bookings/slots?date=not-a-date')->assertStatus(422);
    }

    public function test_booking_rejects_unknown_time_slot(): void
    {
        $user = User::factory()->create();
        $this->completeProfile($user);

        $payload = $this->bookingPayload();
        $payload['preferred_time'] = '11:30 AM';

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/bookings', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('preferred_time');
    }

    public function test_booking_rejects_an_already_taken_slot(): void
    {
        $user = User::factory()->create();
        $this->completeProfile($user);

        $date = now()->addDays(5)->toDateString();
        Booking::factory()->create([
            'preferred_date' => $date,
            'preferred_time' => '10:00 AM',
            'status' => Booking::STATUS_PENDING,
        ]);

        $payload = $this->bookingPayload();
        $payload['preferred_date'] = $date;
        $payload['preferred_time'] = '10:00 AM';

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/bookings', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('preferred_time');
    }
}
