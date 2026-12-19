<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login', ['canRegisterAdmin' => ! $this->adminExists()]);
    }

    /** TEMPORARY: shows the first-admin sign-up form while no admin exists. */
    public function showRegister(): View|RedirectResponse
    {
        if ($this->adminExists()) {
            return redirect()->route('login');
        }

        return view('admin.register');
    }

    /** TEMPORARY: creates the first super admin, then the sign-up closes itself. */
    public function register(Request $request): RedirectResponse
    {
        if ($this->adminExists()) {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::firstOrNew(['email' => $data['email']]);
        $user->name = $data['name'];
        $user->password = $data['password'];
        $user->is_admin = true;
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.apps.index');
    }

    private function adminExists(): bool
    {
        return User::where('is_admin', true)->exists();
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required']]);
        $key = 'login:'.Str::lower($credentials['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['email' => 'Too many attempts. Try again in '.RateLimiter::availableIn($key).' seconds.'])->onlyInput('email');
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);

            return back()->withErrors(['email' => 'Wrong email or password.'])->onlyInput('email');
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.apps.index'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('store.index');
    }
}
