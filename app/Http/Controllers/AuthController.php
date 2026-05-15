<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // 1. Valider les données envoyées par React
        $request->validate([
            'name'     => 'required|string',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'specialty'=> 'required|string',
            'city'     => 'required|string',
        ]);

        // 2. Créer l'utilisateur dans la base de données
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'specialty'=> $request->specialty,
            'city'     => $request->city,
        ]);

        // 3. Créer un token pour cet utilisateur
        $token = $user->createToken('auth_token')->plainTextToken;

        // 4. Retourner le token en JSON
        return response()->json([
            'user'  => $user,
            'token' => $token,
            'role'  => $user->role,
        ], 200);
    }
    public function login(Request $request)
    {
        // Étape 1 : vérifier les données
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Étape 2 : vérifier email + password
        if (!Auth::attempt($request->only('email', 'password'))) {
            // Si mauvais → erreur 401
            return response()->json([
                'message' => 'Email ou mot de passe incorrect'
            ], 401);
        }

        // Étape 3 : trouver l'utilisateur
        $user = User::where('email', $request->email)->first();

        // Étape 4 : créer le token
        $token = $user->createToken('auth_token')->plainTextToken;

        // Étape 5 : répondre en JSON
        return response()->json([
            'user'  => $user,
            'token' => $token
        ], 200);
    }
    public function logout(Request $request)
    {
        // Supprimer le token actuel
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnecté avec succès'
        ], 200);
    }

}
