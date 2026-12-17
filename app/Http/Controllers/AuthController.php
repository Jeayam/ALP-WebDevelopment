<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
    ) {}

    /**
     * Show the login and registration page.
     */
    public function showLogin(): View
    {
        return view('pages.login');
    }

    /**
     * Handle user login submission.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        /** @var array{identifier: string, password: string} $validated */
        $validated = $request->validated();

        $user = $this->authService->authenticate($validated, $request->session());

        $defaultRedirect = in_array($user->role, ['teacher', 'admin'], true)
            ? route('teacher')
            : route('home');

        return redirect()->intended($defaultRedirect);
    }

    /**
     * Handle new child account registration.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        /** @var array{identifier: string, password: string} $validated */
        $validated = $request->validated();

        $this->authService->registerStudent($validated, $request->session());

        return redirect()->route('home');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        $this->authService->logout($request->session());

        return redirect()->route('landing');
    }
}
