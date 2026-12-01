<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_read_their_account(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test Student',
            'email' => 'student@example.test',
            'password' => 'password123',
            'confirm' => 'password123',
            'phone' => '9840000000',
            'interested_country' => 'australia',
        ]);

        $response->assertCreated()->assertJsonPath('email', 'student@example.test')->assertJsonPath('role', 'student');

        $this->getJson('/api/user')->assertOk()->assertJsonPath('name', 'Test Student');

        $this->assertDatabaseHas('users', ['email' => 'student@example.test']);
        $this->assertTrue(Hash::check('password123', User::query()->firstOrFail()->password));
    }

    public function test_user_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create([
            'email' => 'member@example.test',
            'password' => Hash::make('password123'),
        ]);

        $this->postJson('/api/login', ['email' => 'member@example.test', 'password' => 'password123'])
            ->assertOk()
            ->assertJsonPath('id', $user->id);

        $this->getJson('/api/user')->assertOk();

        $this->postJson('/api/logout')->assertOk();

        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_student_can_read_only_their_own_bookings(): void
    {
        $student = User::factory()->create();
        $otherStudent = User::factory()->create();
        $ownBooking = Booking::factory()->for($student)->create();
        Booking::factory()->for($otherStudent)->create();

        $this->getJson('/api/me/bookings')->assertUnauthorized();

        $this->actingAs($student, 'sanctum')->getJson('/api/me/bookings')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.id', $ownBooking->id);
    }

    public function test_invalid_credentials_and_registration_validation_return_422(): void
    {
        $this->postJson('/api/login', ['email' => 'nobody@example.test', 'password' => 'wrong-password'])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'These credentials do not match our records.');

        $this->postJson('/api/register', [
            'name' => 'Invalid',
            'email' => 'not-an-email',
            'password' => 'short',
            'confirm' => 'different',
        ])->assertUnprocessable()->assertJsonValidationErrors(['email', 'password', 'confirm']);
    }

    public function test_forgot_password_uses_a_generic_response(): void
    {
        $this->postJson('/api/forgot-password', ['email' => 'missing@example.test'])
            ->assertOk()
            ->assertJsonPath('message', 'If an account exists for that email, a password reset link has been sent.');

        $this->postJson('/api/forgot-password', ['email' => 'invalid'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_forgot_password_links_to_the_spa_reset_route(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'reset@example.test']);

        $this->postJson('/api/forgot-password', ['email' => $user->email])
            ->assertOk()
            ->assertJsonPath('message', 'If an account exists for that email, a password reset link has been sent.');

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user): bool {
            $url = (string) $notification->toMail($user)->actionUrl;
            $frontendUrl = rtrim((string) config('app.frontend_url'), '/');

            return str_starts_with($url, $frontendUrl.'/#/reset-password?token=')
                && str_contains($url, '&email='.rawurlencode($user->email));
        });
    }

    public function test_password_can_be_reset_with_a_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'reset-flow@example.test']);
        $newPassword = Str::random(18).'A1!';
        $token = null;

        $this->postJson('/api/forgot-password', ['email' => $user->email])->assertOk();

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token): bool {
            $token = $notification->token;

            return true;
        });

        $this->postJson('/api/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ])->assertOk()->assertJsonPath('message', 'Your password has been reset. You can now sign in.');

        $this->assertTrue(Hash::check($newPassword, $user->fresh()->password));
    }
}
