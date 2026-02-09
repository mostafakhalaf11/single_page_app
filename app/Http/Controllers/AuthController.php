<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRegistrationRequest;
use App\Services\UserRegistrationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    protected UserRegistrationService $userRegistrationService;

    public function __construct(UserRegistrationService $userRegistrationService)
    {
        $this->userRegistrationService = $userRegistrationService;
    }
    public function register(UserRegistrationRequest $request)
    {
        $data = $request->validated();
        try {
            DB::beginTransaction();
            $user = $this->userRegistrationService->register($data);
            DB::commit();

            // Log the user in after successful registration
            Auth::login($user);

            return redirect()
                ->route('dashboard')
                ->with('message', 'Registration successful! Welcome.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withErrors([
                'general' => 'Registration failed. Please try again.',
            ]);
        }
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()
                ->route('dashboard')
                ->with('message', 'Login successful!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('message', 'Logout successful.');
    }
}
