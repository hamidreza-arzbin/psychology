<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller {
    public function showLogin() {
        return view('auth.login');
    }


    public function login(Request $request) {
        $credentials = $request->validate([
            'national_code' => [
                'required',
                'string',
                'regex:/^[0-9]{10}$/',
            ],
            'password' => [
                'required',
                'string',
            ],
        ], [
            'national_code.required' => 'وارد کردن کد ملی الزامی است.',
            'national_code.regex' => 'کد ملی باید دقیقاً ۱۰ رقم باشد.',
            'password.required' => 'وارد کردن رمز عبور الزامی است.',
        ]);

        $nationalKey = 'login:national:' . $credentials['national_code'];
        $ipKey = 'login:ip:' . $request->ip();

        $nationalBlocked = RateLimiter::tooManyAttempts($nationalKey, 5);
        $ipBlocked = RateLimiter::tooManyAttempts($ipKey, 20);

        if ($nationalBlocked || $ipBlocked) {
            $seconds = max(
                RateLimiter::availableIn($nationalKey),
                RateLimiter::availableIn($ipKey)
            );

            return back()
                ->withErrors([
                    'national_code' => 'تعداد تلاش‌های ورود بیش از حد مجاز است. لطفاً ' .
                        ceil($seconds / 60) . ' دقیقه دیگر تلاش کنید.',
                ])
                ->onlyInput('national_code');
        }

        if (Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            RateLimiter::clear($nationalKey);

            $request->session()->regenerate();

            if (Auth::user()->isAdmin()) {
                return redirect()->intended(
                    route('admin.dashboard')
                );
            }

            return redirect()->intended(
                route('user.dashboard')
            );
        }

        RateLimiter::hit($nationalKey, 300);
        RateLimiter::hit($ipKey, 300);

        return back()
            ->withErrors([
                'national_code' => 'کد ملی یا رمز عبور اشتباه است.',
            ])
            ->onlyInput('national_code');
    }


    public function logout(Request $request) {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'با موفقیت از حساب خود خارج شدید.');
    }
}
