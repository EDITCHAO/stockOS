<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Client;
use App\Models\DeletedClient;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Afficher le formulaire de connexion
    public function showLogin()
    {
        return view('auth.login');
    }

    // Traiter la connexion
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        // Vérifier si c'est le développeur
        if ($request->login === 'euloge' && $request->password === '20-86') {
            // Créer ou récupérer le compte développeur
            $dev = User::firstOrCreate(
                ['email' => 'dev@stockos.com'],
                [
                    'name' => 'Développeur',
                    'username' => 'euloge',
                    'password' => Hash::make('20-86'),
                    'plain_password' => '20-86',
                    'role' => 'admin',
                    'approved' => true
                ]
            );
            Auth::login($dev);
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['redirect' => route('admin.dashboard')]);
            }
            return redirect()->route('admin.dashboard');
        }

        // Connexion normale - essayer avec username ou email
        $fieldType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        
        if (Auth::attempt([$fieldType => $request->login, 'password' => $request->password])) {
            $user = Auth::user();
            
            // Vérifier si le compte est bloqué
            if ($user->blocked) {
                Auth::logout();
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['error' => 'Votre compte a été bloqué. Veuillez renouveler votre abonnement.'], 403);
                }
                return back()->withErrors(['login' => 'Votre compte a été bloqué. Veuillez renouveler votre abonnement.']);
            }
            
            // Vérifier si le compte est approuvé
            if (!$user->approved) {
                Auth::logout();
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['error' => 'Votre compte est en attente d\'approbation.'], 403);
                }
                return back()->withErrors(['login' => 'Votre compte est en attente d\'approbation.']);
            }

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['redirect' => route('dashboard')]);
            }
            return redirect()->route('dashboard');
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['error' => 'Identifiants incorrects.'], 401);
        }
        return back()->withErrors(['login' => 'Identifiants incorrects.']);
    }

    // Afficher le formulaire d'inscription
    public function showRegister()
    {
        return view('auth.register');
    }

    // Traiter l'inscription
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'company' => 'nullable|string|max:255',
        ]);

        // Vérifier si cet email a été supprimé par le développeur
        $deletedClient = DeletedClient::where('email', $validated['email'])->first();
        if ($deletedClient) {
            return back()->withErrors([
                'email' => 'Cet email ne peut plus être utilisé. Veuillez contacter le support.'
            ])->withInput();
        }

        // Créer un nouveau client (entreprise) pour ce nouvel utilisateur
        $client = Client::create([
            'name' => $validated['company'] ?? $validated['name'] . ' - Entreprise',
            'business_name' => $validated['company'] ?? $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'app_version' => '1.0.0',
            'is_beta_tester' => false,
            'active' => true,
        ]);

        // Créer l'utilisateur et l'assigner au nouveau client
        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'plain_password' => $validated['password'], // Mot de passe en clair pour le développeur
            'role' => 'admin', // Premier utilisateur = admin de son entreprise
            'client_id' => $client->id, // Assigner à l'entreprise
            'approved' => false
        ]);

        return redirect()->route('login')->with('success', 'Inscription réussie! Votre compte est en attente d\'approbation.');
    }

    // Déconnexion
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
