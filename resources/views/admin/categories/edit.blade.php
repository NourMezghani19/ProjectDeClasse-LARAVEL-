@extends('layouts.app')

@section('title', 'Edit category')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">
        Edit the category : <span class="text-purple-600">{{ $category->nm_name }}</span> {{-- show the current name of the category --}}
    </h1>

    <div class="bg-white rounded-xl shadow-lg p-8">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf {{-- CSRF token for security --}}
            @method('PUT') {{-- un formulaire ne peut envoyer que deux méthodes HTTP : GET et POST  , le navigateur ne supporte que get et post  --}} 

            <div class="mb-6">
                <label for="nm_name" class="block text-sm font-medium text-gray-700 mb-2">
                    Name of the category <span class="text-red-500">*</span>
                </label>
                {{-- name et id : name est utilisé pour l’envoi des données vers le backend, 
                alors que id est utilisé pour l’affichage et l’interaction côté navigateur. 
                Sans name, la valeur ne sera jamais envoyée au serveur, même si le champ est rempli. }}
                
                {{-- old() : pour garder la valeur saisie en cas d'erreur de validation --}}
                <input 
                    type="text" 
                    name="nm_name" 
                    id="nm_name" 
                    value="{{ old('nm_name', $category->nm_name) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-purple-500 focus:border-purple-500 @error('nm_name') border-red-500 @enderror"
                    placeholder="Ex: Concert, Conférence, Atelier..."
                >
                @error('nm_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-10 flex justify-end space-x-4">
                <a href="{{ route('admin.categories.index') }}"
                   class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                
                <button type="submit"
                        class="bg-purple-600 text-white px-8 py-4 rounded-lg font-medium hover:bg-purple-700 transition duration-200">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection