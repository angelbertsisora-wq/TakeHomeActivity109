<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class GoogleLoginController extends Controller
{
    public function redirectToGoogle()
    {
        try {
            // Verify configuration is loaded
            $clientId = config('services.google.client_id');
            $clientSecret = config('services.google.client_secret');
            $redirect = config('services.google.redirect');
            
            if (empty($clientId) || empty($clientSecret)) {
                return redirect('/login')->with('error', 'Google OAuth credentials are not configured. Please check your .env file.');
            }
            
            // Use the configured redirect URI
            return Socialite::driver('google')
                ->redirectUrl($redirect)
                ->redirect();
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Error initiating Google sign-in: ' . $e->getMessage());
        }
    }

    public function handleGoogleCallback()
    {
        try {
            $redirect = config('services.google.redirect');
            $googleUser = Socialite::driver('google')
                ->redirectUrl($redirect)
                ->stateless()
                ->user();
            
            // Store user data in the session
            session(['user' => [
                'id' => $googleUser->getId(),
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'avatar' => $googleUser->getAvatar(),
            ]]);
            
            // Redirect to the home route
            return redirect('/');
        } catch (\Exception $e) {
            // Handle error - redirect back to login with error message
            return redirect('/login')->with('error', 'Failed to sign in with Google. Please try again.');
        }
    }
}