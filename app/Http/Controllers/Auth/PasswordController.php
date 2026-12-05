<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

/**
 * Recuperación y cambio de contraseña para todos los usuarios.
 * Incluye el enlace por correo y el cambio estando con sesión iniciada.
 */
class PasswordController extends Controller
{
    // Formulario "olvidé mi contraseña".
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // Envía el enlace de recuperación al correo indicado.
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Escribe el correo de tu cuenta.',
            'email.email' => 'Escribe un correo electrónico válido.',
        ]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Enviamos el enlace para restablecer tu contraseña. Revisa tu correo.');
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()->withErrors([
                'email' => 'Espera un momento antes de solicitar otro enlace.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'No encontramos una cuenta con ese correo. Verifica el dato e intenta de nuevo.',
        ])->onlyInput('email');
    }

    // Formulario para definir la nueva contraseña desde el enlace del correo.
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->input('email', ''),
        ]);
    }

    // Valida el token y guarda la nueva contraseña.
    public function reset(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ], [
            'email.required' => 'Escribe el correo de tu cuenta.',
            'password.required' => 'Escribe la nueva contraseña.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', 'Tu contraseña fue actualizada. Ingresa con la nueva contraseña.')
            : back()->withErrors([
                'email' => 'El enlace no es válido o ya venció. Solicita uno nuevo.',
            ])->withInput($request->only('email'));
    }

    // Formulario de cambio de contraseña para un usuario conectado.
    public function showChangeForm()
    {
        return view('auth.change-password');
    }

    // Verifica la contraseña actual y guarda la nueva.
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Escribe tu contraseña actual.',
            'password.required' => 'Escribe la nueva contraseña.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.different' => 'La nueva contraseña debe ser diferente a la actual.',
        ]);

        $user = $request->user();

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Tu contraseña actual no es correcta.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('status', 'Contraseña cambiada correctamente.');
    }
}
