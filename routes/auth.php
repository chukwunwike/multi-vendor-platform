<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/* |-------------------------------------------------------------------------- | Auth Routes (Simplified — replace with Breeze after composer install) |-------------------------------------------------------------------------- */

Route::middleware('guest')->group(function () {
    Route::get('/register', fn() => view('auth.register'))->name('register');
    Route::post('/register', function (Request $request) {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:8|confirmed',
            ]);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            Auth::login($user);
            return redirect('/');
        }
        );

        Route::get('/login', fn() => view('auth.login'))->name('login');
        Route::post('/login', function (Request $request) {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
            ]);

            if (Auth::attempt($credentials, $request->boolean('remember'))) {
                $request->session()->regenerate();

                // Merge guest cart
                app(\App\Services\CartService::class)->mergeGuestCart();

                return redirect()->intended('/');
            }

            return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
        }
        );    });

Route::middleware('auth')->group(function () {
    Route::post('/logout', function (Request $request) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect('/');
        }
        )->name('logout');    });
