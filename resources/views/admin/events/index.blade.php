@extends('layouts.app')
@section('title', 'Events List')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-indigo-900">List of Events</h1>
        
        <button 
            x-data
            class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition shadow-sm flex items-center gap-2">

            <a href="{{ route('admin.events.create') }}" >
                        Create event
            </a>     
        </button>
    </div>

    {{-- IMPORTANT : On retire 'overflow-hidden' pour permettre au menu de sortir du tableau --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Event name</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Start date</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase">End Date</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Pricing</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Capacity</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Place</th>
                    <th class="px-6 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($events as $event)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-bold text-gray-900">{{ $event->nm_title }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($event->nm_start_date)->format('M d, Y, g:i A') }}</td>
                    <!-- Carbon est la bibliothèque PHP utilisée par Laravel pour manipuler les dates.
                    Par défaut, une date venant de la base de données est une simple chaîne de caractères (ex: 2026-01-15 20:00:00).
                    parse() transforme cette chaîne en un objet Carbon, ce qui permet d'utiliser des fonctions puissantes comme format()
                    Sans Carbon, si tu veux ajouter 30 jours à une date, tu dois calculer les secondes, gérer les mois de 28, 30 ou 31 jours et les années bissextiles. 
                    Carbon gère toute cette complexité mathématique pour toi. -->
                    <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($event->nm_end_date)->format('M d, Y, g:i A') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $event->nm_price }} TND</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $event->nm_capacity }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600 font-medium text-indigo-600">{{ $event->nm_place }}</td>
                    
                    {{-- Actions --}}
                    <td class="px-6 py-4 text-right">
                        <div class="relative inline-block text-left" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false" class="text-gray-400 hover:text-gray-600 focus:outline-none p-1 rounded-full hover:bg-gray-100 transition">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                                </svg>
                            </button>

                            {{-- Menu déroulant avec détection de position --}}
                            <div x-show="open" 
                                 x-cloak
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 {{-- La classe 'bottom-full mb-2' s'active si on est sur les dernières lignes (index > total-2) --}}
                                 :class="{'bottom-full mb-2': {{ $loop->last || $loop->iteration > ($events->count() - 1) ? 'true' : 'false' }}, 'top-full mt-2': !{{ $loop->last || $loop->iteration > ($events->count() - 1) ? 'true' : 'false' }}}"
                                 class="absolute right-0 w-32 origin-top-right bg-white border border-gray-200 rounded-lg shadow-xl z-[100] ring-1 ring-black ring-opacity-5">
                                
                                <div class="py-1 px-1">
                                    <a href="{{ route('admin.events.edit', $event->nm_id) }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 rounded-md transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.events.destroy', $event->nm_id) }}" method="POST" onsubmit="return confirm('Confirm archive?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="flex w-full items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-md transition text-left">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        {{ $events->links() }}
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
