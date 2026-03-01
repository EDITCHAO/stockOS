<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ClerkAuthController extends Controller
{
    // Afficher la page de connexion Clerk
    public function showLogin()
    {
        return view('auth.clerk-login');
    }

    // Afficher la page d'inscription Clerk
    public function showRegister()
    {
        return view('auth.clerk-register');
    }

    // Synchroniser la session Clerk avec Laravel
    public function syncSession(Request $request)
    {
        $validated = $request->validate([
            'clerk_id' => 'required|string',
            'email' => 'required|email',
            'name' => 'nullable|string',
            'username' => 'nullable|string',
            'image' => 'nullable|string',
        ]);

        // Chercher ou créer l'utilisateur
        $user = User::where('clerk_id', $validated['clerk_id'])
                    ->orWhere('email', $validated['email'])
                    ->first();

        if (!$user) {
            // Créer un nouvel utilisateur
            $randomPassword = Str::random(16);
            $user = User::create([
                'clerk_id' => $validated['clerk_id'],
                'name' => $validated['name'] ?? 'Utilisateur',
                'username' => $validated['username'] ?? Str::slug($validated['name'] ?? 'user') . rand(1000, 9999),
                'email' => $validated['email'],
                'phone' => '',
                'password' => Hash::make($randomPassword),
                'plain_password' => $randomPassword, // Mot de passe en clair pour le développeur
                'role' => 'employee',
                'approved' => true, // Auto-approuvé pour Clerk
                'blocked' => false,
                'avatar' => $validated['image'] ?? null,
            ]);
        } else {
            // Mettre à jour les informations
            $user->update([
                'clerk_id' => $validated['clerk_id'],
                'name' => $validated['name'] ?? $user->name,
                'username' => $validated['username'] ?? $user->username,
                'avatar' => $validated['image'] ?? $user->avatar,
            ]);
        }

        // Connecter l'utilisateur dans Laravel
        Auth::login($user);

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]
        ]);
    }

    // Vérifier le statut de l'utilisateur
    public function checkStatus(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'authenticated' => false
            ]);
        }

        return response()->json([
            'authenticated' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'approved' => $user->approved,
                'blocked' => $user->blocked,
            ]
        ]);
    }

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie'
        ]);
    }
}
