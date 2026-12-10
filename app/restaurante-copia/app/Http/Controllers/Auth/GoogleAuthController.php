<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (! $this->isConfigured()) {
            return redirect()->route('login')->withErrors([
                'login' => 'El inicio de sesión con Google no está configurado. Contacta al administrador.',
            ]);
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        if (! $this->isConfigured()) {
            return redirect()->route('login')->withErrors([
                'login' => 'El inicio de sesión con Google no está configurado. Contacta al administrador.',
            ]);
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable) {
            return redirect()->route('login')->withErrors([
                'login' => 'No se pudo completar la autenticación con Google. Intenta nuevamente.',
            ]);
        }

        $email = trim((string) $googleUser->getEmail());
        $googleId = trim((string) $googleUser->getId());

        if ($email === '' || $googleId === '') {
            return redirect()->route('login')->withErrors([
                'login' => 'Google no proporcionó la información necesaria para iniciar sesión.',
            ]);
        }

        $user = User::query()->with('role')->where('google_id', $googleId)->first();

        if (! $user) {
            $user = User::query()->with('role')->where('email', $email)->first();
        }

        if (! $user) {
            return redirect()->route('login')->withErrors([
                'login' => 'Tu correo de Google no está autorizado para acceder al sistema.',
            ]);
        }

        if (! $user->is_active) {
            return redirect()->route('login')->withErrors([
                'login' => 'Tu cuenta está desactivada. Contacta al administrador.',
            ]);
        }

        if (! $user->role) {
            return redirect()->route('login')->withErrors([
                'login' => 'Tu usuario no tiene un rol asignado. Contacta al administrador.',
            ]);
        }

        // Si el usuario ya tiene google_id distinto, no permitir secuestro de cuenta.
        if (! empty($user->google_id) && $user->google_id !== $googleId) {
            return redirect()->route('login')->withErrors([
                'login' => 'Esta cuenta ya está vinculada a otro usuario de Google.',
            ]);
        }

        // Vincular cuenta Google con usuario existente autorizado.
        $updates = [];
        if (empty($user->google_id)) {
            $updates['google_id'] = $googleId;
        }
        $avatar = $googleUser->getAvatar();
        if (is_string($avatar) && $avatar !== '') {
            $updates['google_avatar'] = $avatar;
        }
        $updates['google_linked_at'] = now();

        if (! empty($updates)) {
            $user->forceFill($updates)->save();
        }

        Auth::login($user, true);
        request()->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    private function isConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'))
            && filled(config('services.google.redirect'));
    }
}
