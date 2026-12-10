<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->to($this->redirectPathFor(Auth::user()));
        }

        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Ingresa tu correo o usuario.',
            'password.required' => 'Ingresa tu contraseña.',
        ]);

        $login = trim((string) $credentials['login']);
        $password = (string) $credentials['password'];
        $remember = $request->boolean('remember');

        $user = User::query()
            ->with('role')
            ->where('email', $login)
            ->orWhere('name', $login)
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'login' => 'Las credenciales ingresadas no son válidas.',
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'login' => 'Tu cuenta está desactivada. Contacta al administrador.',
            ]);
        }

        if (! $user->role) {
            throw ValidationException::withMessages([
                'login' => 'Tu usuario no tiene un rol asignado. Contacta al administrador.',
            ]);
        }

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended($this->redirectPathFor($user));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Sesión cerrada correctamente.');
    }

    private function redirectPathFor(?User $user): string
    {
        if (! $user || ! $user->role) {
            return route('login');
        }

        return match ($user->role->slug) {
            'administrador', 'cajero', 'mesero', 'cocinero' => route('admin.dashboard'),
            default => route('admin.dashboard'),
        };
    }
}
