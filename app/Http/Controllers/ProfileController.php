<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\UserMembresia;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
public function edit(Request $request)
{
    $user = $request->user()->load('membresiaActiva.membresia');

    $membresiaActiva = UserMembresia::with('membresia')
        ->where('user_id', $user->id)
        ->where('estado', 'activa')
        ->where('fecha_fin', '>=', now())
        ->first();

    $bloque = floor(now()->timestamp / 30);
    $segundosRestantes = 30 - (now()->timestamp % 30);

    return view('profile.edit', compact(
        'user',
        'membresiaActiva',
        'bloque',
        'segundosRestantes'
    ));
}


    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password', 'max:50'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
