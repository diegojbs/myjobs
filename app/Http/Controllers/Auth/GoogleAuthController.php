<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    /**
     * Redirect to Google OAuth page.
     */
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google OAuth callback.
     */
    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Find or create user
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // Update Google ID if not set
                if (empty($user->google_id)) {
                    $user->update([
                        'google_id' => $googleUser->getId(),
                        'avatar' => $googleUser->getAvatar(),
                    ]);
                }

                // Mark email as verified if provided by Google
                if ($googleUser->user['email_verified'] ?? false) {
                    if ($user->email_verified_at === null) {
                        $user->email_verified_at = now();
                        $user->save();
                    }
                }
            } else {
                // Create new user
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'email_verified_at' => ($googleUser->user['email_verified'] ?? false) ? now() : null,
                    'password' => Hash::make(Str::random(32)), // Random password
                ]);
            }

            // Log the user in
            session(['login_method' => 'google']);
            Auth::login($user, true);

            return redirect()->intended('/admin');
        } catch (\Exception $e) {
            return redirect('/admin/login')
                ->with('error', 'Error al iniciar sesión con Google. Por favor, intenta de nuevo.');
        }
    }
}
