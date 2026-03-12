<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    /**
     * Display the session-based login page.
     */
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('auth_user_id')) {
            return redirect()->route('tasks.index');
        }

        return view('auth.login');
    }

    /**
     * Display account creation page for real user onboarding.
     */
    public function showRegister(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('auth_user_id')) {
            return redirect()->route('tasks.index');
        }

        return view('auth.register');
    }

    /**
     * Authenticate the user and persist identity in session.
     */
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:64'],
        ]);

        try {
            $user = User::where('email', $validated['email'])->first();

            if (! $user || ! Hash::check($validated['password'], $user->password)) {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Invalid email or password.']);
            }

            $request->session()->regenerate();
            $request->session()->put([
                'auth_user_id' => $user->id,
                'auth_user_name' => $user->name,
            ]);

            return redirect()
                ->route('tasks.index')
                ->with('success', 'Welcome back, '.$user->name.'!');
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Authentication failed due to a server issue. Please try again.');
        }
    }

    /**
     * Register a new user with secure validation and auto login.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:60'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:64', 'confirmed'],
        ]);

        try {
            $user = User::create([
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'password' => $validated['password'],
            ]);

            $request->session()->regenerate();
            $request->session()->put([
                'auth_user_id' => $user->id,
                'auth_user_name' => $user->name,
            ]);

            return redirect()
                ->route('tasks.index')
                ->with('success', 'Account created successfully. Welcome, '.$user->name.'!');
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Account creation failed due to a server issue.');
        }
    }

    /**
     * Destroy the current user session.
     */
    public function logout(Request $request): RedirectResponse
    {
        try {
            $request->session()->forget(['auth_user_id', 'auth_user_name']);
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('auth.login')
                ->with('success', 'You have been logged out securely.');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('auth.login')
                ->with('error', 'An issue occurred while logging out.');
        }
    }
}
