<?php
namespace App\Http\Controllers;
// On importe le modèle User pour interagir avec la table users
use App\Models\User;
// Pour gérer les requêtes HTTP
use Illuminate\Http\Request;
// Pour l'authentification (login, logout)
use Illuminate\Support\Facades\Auth;
// Validation des formulaires de login et register
use App\Http\Requests\LoginRequest;
use App\Http\Requests\UserRequest;
class AuthController extends Controller
{
    // Affiche le formulaire de connexion
    public function showLogin()
    {
        return view('auth.login'); // Retourne la vue login.blade.php
    }
    // Gère la soumission du formulaire de login
    public function login(LoginRequest $request)
    {
        // On récupère les informations envoyées dans le formulaire
        $credentials = [
            'nm_email' => $request->nm_email,  // Email entré par l'utilisateur
            'password' => $request->nm_password, // Mot de passe entré par l'utilisateur
        ];
        // Vérifie si les informations correspondent à un utilisateur
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Sécurité : régénère l'ID de session pour éviter le vol de session
            // Vérifie le rôle de l'utilisateur connecté
            if (Auth::user()->nm_role === 'admin') {
                return redirect()->route('admin.events.index'); // Redirige l'admin vers son dashboard
            }
            return redirect()->route('events.index'); // Redirige un utilisateur classique vers la page d'événements
        }
        // Si les informations sont incorrectes, on renvoie une erreur
        return back()
            ->withErrors(['nm_email' => 'Incorrect email or password.']) // Message d'erreur affiché sur le formulaire
            ->withInput(); // Garde les champs du formulaire remplis sauf le mot de passe
    }
    // Affiche le formulaire d'inscription
    public function showRegister()
    {
        return view('auth.register'); // Retourne la vue register.blade.php
    }
    // Gère la soumission du formulaire d'inscription
    public function register(UserRequest $request)
    {
        $data = $request->validated(); // Valide les données selon les règles définies dans UserRequest
        $data['nm_password'] = bcrypt($data['nm_password']); // On hash le mot de passe avant de l'enregistrer
        $data['nm_role'] = 'user'; // Par défaut, un nouvel utilisateur est un "user"
        User::create($data); // Créé un nouvel utilisateur dans la base de données
        // Connecte automatiquement l'utilisateur après l'inscription
        Auth::attempt([
            'nm_email' => $data['nm_email'], 
            'password' => $request->nm_password // Attention : ici on utilise le mot de passe en clair du formulaire
        ]);
        return redirect()->route('login'); // Redirige vers la page de connexion (login)
    }
    // Déconnexion de l'utilisateur
    public function logout(Request $request)
    {
        Auth::logout(); // Déconnecte l'utilisateur
        $request->session()->invalidate(); // Invalide la session actuelle
        $request->session()->regenerateToken(); // Change le token CSRF pour sécurité
        return redirect()->route('events.index'); // Redirige vers la page principale
    }
}
