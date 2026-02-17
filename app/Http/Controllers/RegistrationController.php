<?php

namespace App\Http\Controllers;
use App\Models\User;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Http\Requests\RegistrationRequest;
use Illuminate\Support\Facades\DB;


class RegistrationController extends Controller
{
    // Inscrire un utilisateur à un événement
    public function store(Request $request)
    {
        $user = $request->user();
        $event = Event::findOrFail($request->nm_event_id);

        // Vérifier si l'utilisateur est déjà inscrit
        if ($event->users()->where('nm_user_id', $user->nm_id)->exists()) {
            return redirect()->back()->with('error', 'You are already registered.');
        }

        // Vérifier la capacité
        if ($event->nm_capacity <= $event->registrations()->count()) {
            return redirect()->back()->with('error', 'No seats available.');
        }

        // Transaction pour ajouter l'inscription et diminuer la capacité
        DB::transaction(function() use ($event, $user) {
            $event->users()->attach($user->nm_id);//méthode attach pour ajouter une entrée dans la table pivot si on a une relation many-to-many
            $event->decrement('nm_capacity', 1); // diminue de 1 la capacité
        });

        return redirect()->back()->with('success', 'Registration successful!');
    }

    // Désinscription
    public function destroy(Request $request, Event $event)
    {
        $user = $request->user();

        if ($event->users()->where('nm_user_id', $user->nm_id)->exists()) {
            $event->users()->detach($user->nm_id);
            $event->increment('nm_capacity', 1); // réaugmenter la capacité
            return redirect()->back()->with('success', 'You have been unregistered.');
        }

        return redirect()->back()->with('error', 'You are not registered for this event.');
    }

    // Liste des inscriptions de l'utilisateur
    public function myRegistrations(Request $request)
    {
        $registrations = $request->user()->events()->paginate(10);
        return view('users.registrations', compact('registrations'));
    }
    public function allRegistrations()
{
    // Récupérer toutes les inscriptions des utilisateurs simples
    // Ici j'assume que le rôle simple user = 'user'
    $registrations = User::where('nm_role', 'user')
        ->with('events') // charger les événements liés
        ->get();

    return view('admin.registrations.index', compact('registrations'));
}
}