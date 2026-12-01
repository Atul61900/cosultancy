<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the administrator sign-in form.
     */
    public function showLogin(): View|RedirectResponse
    {
        $user = Auth::guard('web')->user();

        if ($user instanceof User && $user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * Authenticate an administrator using the web session guard.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->payload();

        if (! Auth::guard('web')->attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ], $credentials['remember'])) {
            return back()
                ->withErrors(['email' => 'These credentials do not match our records.'])
                ->withInput($request->only('email', 'remember'));
        }

        $user = Auth::guard('web')->user();

        if (! $user instanceof User || ! $user->isAdmin()) {
            Auth::guard('web')->logout();

            return back()
                ->withErrors(['email' => 'Administrator access is required.'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * End the administrator session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('site-management.login')->with('status', 'You have been signed out.');
    }
}
