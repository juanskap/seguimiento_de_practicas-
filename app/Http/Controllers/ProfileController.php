<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Perfil del usuario conectado y cambio de foto.
 */
class ProfileController extends Controller
{
    // Muestra el perfil con los datos de estudiante o tutor.
    public function index(Request $request)
    {
        $user = $request->user()->loadMissing(['student', 'tutor.user', 'tutor.company']);

        return view('profile.index', compact('user'));
    }

    // Valida y guarda la nueva foto, borrando la anterior.
    public function updateAvatar(Request $request)
    {
        $data = $request->validate([
            'avatar' => ['required', 'image', 'max:2048', 'mimes:jpg,jpeg,png,webp'],
        ], [
            'avatar.image' => 'Selecciona una imagen válida.',
            'avatar.max' => 'La imagen no debe superar 2 MB.',
            'avatar.mimes' => 'Usa una imagen JPG, PNG o WEBP.',
        ]);

        $user = $request->user();
        $oldAvatar = $user->avatar;
        $path = $request->file('avatar')->store(
            'avatars/user-' . $user->id,
            'public'
        );

        $user->update(['avatar' => $path]);

        if ($oldAvatar && $oldAvatar !== $path && Storage::disk('public')->exists($oldAvatar)) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return back()->with('status', 'Foto de perfil actualizada.');
    }
}
