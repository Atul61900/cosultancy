<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Return the authenticated user data.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user('sanctum');

        if (! $user instanceof User) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return response()->json($this->userData($user));
    }

    /**
     * Register a new student account and log them in.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::query()->create([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->lower()->toString(),
            'phone' => $request->input('phone'),
            'password' => Hash::make($request->string('password')->toString()),
            'interested_country' => $request->input('interested_country'),
            'role' => User::ROLE_STUDENT,
        ]);

        Auth::guard('web')->login($user);

        return response()->json($this->userData($user), 201);
    }

    /**
     * Log the user in (session based for the SPA) or return an error.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->payload();
        $remember = (bool) ($credentials['remember'] ?? false);
        unset($credentials['remember']);

        if (! Auth::guard('web')->attempt($credentials, $remember)) {
            return response()->json([
                'message' => 'These credentials do not match our records.',
            ], 422);
        }

        /** @var User $user */
        $user = Auth::guard('web')->user();

        return response()->json($this->userData($user));
    }

    /**
     * Log the user out.
     */
    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        // Clear Sanctum's cached user so a reused application instance cannot
        // restore the session identity on the following request.
        Auth::forgetGuards();

        return response()->json(['message' => 'Logged out.']);
    }

    /**
     * Create a password reset token for the given email.
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $user = User::query()->where('email', $request->string('email')->lower()->toString())->first();

        if ($user) {
            Password::sendResetLink([
                'email' => $user->email,
            ]);
        }

        return response()->json([
            'message' => 'If an account exists for that email, a password reset link has been sent.',
        ]);
    }

    /**
     * Reset the password for the given token.
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $status = Password::reset(
            $request->payload(),
            function ($user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            },
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json(['message' => 'Your password has been reset. You can now sign in.']);
        }

        return response()->json([
            'message' => 'This password reset token is invalid or has expired.',
        ], 422);
    }

    /**
     * Build the user data returned to clients.
     *
     * @return array<string, mixed>
     */
    private function userData(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->role,
            'interested_country' => $user->interested_country,
            'email_verified_at' => $user->email_verified_at,
            'created_at' => $user->created_at,
        ];
    }
}
