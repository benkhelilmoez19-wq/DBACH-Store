<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    /**
     * Affiche le formulaire d'inscription
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Gère la création du compte et la connexion
     */
    public function register(Request $request)
    {
        // 1. Validation stricte des données
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string|max:500',
        ], [
            'email.unique' => 'Cet email est déjà utilisé par un autre m3alem.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
            'password.min' => 'Le mot de passe doit faire au moins 8 caractères.'
        ]);

        try {
            // 2. Création de l'utilisateur
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'phone'    => $request->phone,
                'address'  => $request->address,
                'role'     => 'client', // Sécurité : on force le rôle client ici
            ]);

            // 3. Connexion automatique après inscription
            Auth::login($user);

            // 4. Redirection intelligente
            // Si c'est un client, retour à l'index (route 'home')
            // Si jamais c'est un admin (au cas où), vers le dashboard
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Bienvenue dans votre panel, Admin.');
            }

            return redirect()->route('home')->with('success', 'Inscription réussie ! Bienvenue chez MOEZ DBACH.');

        } catch (\Exception $e) {
            // En cas d'erreur imprévue (base de données, etc.)
            Log::error("Erreur Inscription: " . $e->getMessage());
            return back()->withInput()->with('error', 'Une erreur est survenue lors de la création de votre compte.');
        }
    }
}