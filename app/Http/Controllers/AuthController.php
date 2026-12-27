<?php

namespace App\Http\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Validation\ValidationException;

class AuthController extends Controller
{
    public function show()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required','email'],
            'password'=>['required','string'],
        ]);

        $key ='login:' .Str::lower($credentials['email']).'|'.$request->ip();
        if(RateLimiter::tooManyAttempts($key,5)) {
                        $minutes = (int)ceil(RateLimiter::availableIn($key)/60);
            throw
        ValidationException::withMessages([
            'email' => "Too many attempts.Try again in {$minutes} minute(s).",
          ]);
        }

        if (!Auth::attempt($credentials)) {
            RateLimiter::hint($key,900);
            throw
        ValidationException::withMessages([
            'email'=>'Wrong email or password.']);
            }
            RateLimiter::clear($key);
            $request->session()->regenerate();
              return
            redirect()->intended('/admin/requests');
            }

            public function logout(Request $request)
            {
                Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

                return
            redirect()->route('login');
            }
}
