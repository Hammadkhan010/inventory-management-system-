<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class SocialAuthController extends Controller
{
    /**
     * Redirect the user to Google's OAuth page.
     */
    public function redirectToGoogle()
    {
        // dd(config('services.google.redirect'));
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle the callback from Google.
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Google login failed. Please try again.');
        }

        // Validate that we received an email
        if (!$googleUser->getEmail()) {
            return redirect()->route('login')->with('error', 'Unable to retrieve email from Google. Please try again.');
        }

        // Check if user already exists by google_id
        $user = User::where('google_id', $googleUser->getId())->first();

        if (!$user) {
            // Check if email already exists (account exists but not linked to Google)
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // Link existing account to Google
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar'    => $googleUser->getAvatar(),
                ]);
            } else {
                // Create brand new user
                $user = User::create([
                    'name'        => $googleUser->getName(),
                    'email'       => $googleUser->getEmail(),
                    'google_id'   => $googleUser->getId(),
                    'avatar'      => $googleUser->getAvatar(),
                    'password'    => Hash::make(Str::random(32)), // Placeholder — Google users log in via OAuth only
                    'is_verified' => true, // Google accounts are pre-verified
                ]);
            }
        }

        // Log the user in
        Auth::login($user, true);

        return redirect()->intended(route('dashboard'));
    }
}
