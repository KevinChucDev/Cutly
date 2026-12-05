<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class RegisterController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('auth/Register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(['client', 'barber'])],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'shop_name' => ['required_if:role,barber', 'nullable', 'string', 'max:120'],
            'location' => ['required_if:role,barber', 'nullable', 'string', 'max:150'],
        ], [
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'shop_name.required_if' => 'Ingresa el nombre de tu barbería.',
            'location.required_if' => 'Ingresa la ubicación de tu barbería.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);

            if ($user->isBarber()) {
                Shop::create([
                    'user_id' => $user->id,
                    'barber_name' => $user->name,
                    'name' => trim($validated['shop_name']),
                    'location' => trim($validated['location']),
                    'services' => [
                        ['name' => 'Corte clásico', 'price' => 150, 'duration' => 40],
                        ['name' => 'Fade / Desvanecido', 'price' => 180, 'duration' => 50],
                        ['name' => 'Corte + Barba', 'price' => 250, 'duration' => 60],
                    ],
                    'active' => true,
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return $user->isBarber()
            ? redirect()->route('barber.dashboard')
            : redirect()->route('client.dashboard');
    }
}