<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerAuthController extends Controller
{
    public function showLogin(): View
    {
        return view('frontend.auth.login', ['seo' => ['title' => 'Customer Login | '.setting('site_name')]]);
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        if (! Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->with('error', 'These credentials do not match our records.');
        }

        if (! Auth::guard('web')->user()->status) {
            Auth::guard('web')->logout();

            return back()->with('error', 'Your account is inactive. Please contact support.');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('account.dashboard'));
    }

    public function showRegister(): View
    {
        return view('frontend.auth.register', ['seo' => ['title' => 'Create Account | '.setting('site_name')]]);
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::create($request->validated());

        Auth::guard('web')->login($user);

        return redirect()->route('account.dashboard')->with('success', 'Welcome to '.setting('site_name', 'Go On Vacations').'!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
