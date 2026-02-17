@extends('layouts.app')

@section('title', 'Profil Utilisateur')

@section('content')
<div class="max-w-4xl mx-auto mt-10 px-4">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Content -->
        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-500">Nom</p>
                    <p class="font-semibold text-gray-800">{{ $user->nm_name }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Email</p>
                    <p class="font-semibold text-gray-800">{{ $user->nm_email }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Rôle</p>
                    <span class="inline-block px-3 py-1 rounded-full text-sm 
                                 bg-purple-100 text-purple-700 font-medium">
                        {{ ucfirst($user->nm_role) }}
                    </span>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Date d’inscription</p>
                    <p class="font-semibold text-gray-800">
                        {{ $user->created_at->format('d/m/Y') }}
                    </p>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end pt-6 border-t">
                <a href="{{ url()->previous() }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 
                          bg-purple-600 text-white rounded-lg 
                          hover:bg-purple-700 transition">
                    ← Retour
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
