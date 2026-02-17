<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Categorie;
use App\Http\Requests\EventRequest;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // Liste des événements (utilisateur)
    public function index(Request $request)
    {
        $query = Event::query();//initialise une requête sur le modèle Event

        if ($request->filled('search')) {
            $query->where('nm_title', 'like', "%{$request->search}%");
        }

        $events = $query->paginate(10);//nombre d'evénements par page

        return view('events.index', compact('events'));
    }
    // Liste des événements (Admin)
    public function adminIndex()
    {
        // On récupère tous les événements, triés par date de création décroissante, 10 par page

        $events = Event::orderBy('created_at', 'desc')->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    // Détail d'un événement
    public function show($id)
    {
        // Récupérer l'événement avec sa catégorie
        $event = Event::with('categorie')->findOrFail($id);
        
        // Récupérer des événements similaires (même catégorie, max 6)
        $relatedEvents = Event::with('categorie')
            ->where('nm_id', '!=', $id)
            ->where('nm_start_date', '>=', now())//Ignore les événements passés
            ->inRandomOrder()// Récupère les événements similaires dans un ordre aléatoire
            ->limit(6)
            ->get();//il n'y a pas assez d'événements similaires, on affiche ceux d'autres catégories
        
        return view('events.show', compact('event', 'relatedEvents'));
    }
    // Formulaire création événement (Admin)
    public function create()
    {
        $categories = Categorie::all();
        return view('admin.events.create', compact('categories'));
    }

   public function store(EventRequest $request)
    {
        // Récupère les données validées
        $validated = $request->validated();

        // Gestion obligatoire de l'upload d'image (nm_image)
        //hasfile : Sert à vérifier si l’utilisateur a bien envoyé un fichier.
        //file()->isValid() : Permet de s’assurer que le fichier a été correctement uploadé sans erreur.
        if ($request->hasFile('nm_image') && $request->file('nm_image')->isValid()) {
            $path = $request->file('nm_image')->store('events', 'public');//enregistre le fichier dans le disque de stockage exp : storage/app/public/events/nom_du_fichier.jpg
            $validated['nm_image'] = $path;  // ex: events/nomfichier.jpg
        } 
        else {
            // Si pas d'image envoyée, met null ou une image par défaut
            $validated['nm_image'] = null;
        }

        // Ajoute l'utilisateur connecté comme créateur (obligatoire si colonne existe)
        // $validated['created_by'] = auth()->id();

        // Option utile : synchroniser is_free avec price (logique métier)
        $validated['nm_is_free'] = ($validated['nm_price'] ?? 0) == 0;

        // Création de l'événement
        Event::create($validated);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event created successfully');
    }

    // Formulaire édition événement (Admin)
    public function edit(Event $event)
    {
        $categories = Categorie::all();
        return view('admin.events.edit', compact('event', 'categories'));
    }

    public function update(EventRequest $request, Event $event)
    {
        $validated = $request->validated();

        // Gestion de la nouvelle image (remplace l'ancienne si uploadée)
        if ($request->hasFile('nm_image') && $request->file('nm_image')->isValid()) {
            // Option : supprimer l'ancienne image si tu veux (avec Storage::delete)
            // Storage::disk('public')->delete($event->nm_image);

            $path = $request->file('nm_image')->store('events', 'public');
            $validated['nm_image'] = $path;
        }

        // Pas besoin de toucher nm_created_by lors de l'update

        $validated['nm_is_free'] = ($validated['nm_price'] ?? 0) == 0;

        $event->update($validated);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event updated successfully');
    }

    // Supprimer un événement (Admin)
    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Event deleted successfully');
    }
}