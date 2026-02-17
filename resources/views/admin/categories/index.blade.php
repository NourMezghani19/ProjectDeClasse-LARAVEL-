@extends('layouts.app')

@section('title', 'Category List')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    
    * {
        font-family: 'Inter', sans-serif;
    }
    
    /* Modal Styles */
    .modal-backdrop {
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
    }
    
    .modal-content {
        background: white;
        border-radius: 16px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
        max-width: 480px;
        width: 90%;
    }
    
    .modal-header {
        background: #ffffff;
        padding: 2rem;
        border-radius: 16px 16px 0 0;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .modal-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #111827;
        margin: 0;
    }
    
    .modal-body {
        padding: 2rem;
    }
    
    .form-label {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }
    
    .required {
        color: #ef4444;
    }
    
    .form-input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.9375rem;
        transition: all 0.2s;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #6b7280;
        box-shadow: 0 0 0 3px rgba(107, 114, 128, 0.1);
    }
    
    .form-input.error {
        border-color: #ef4444;
    }
    
    .error-message {
        color: #ef4444;
        font-size: 0.8125rem;
        margin-top: 0.5rem;
    }
    
    .modal-footer {
        display: flex;
        gap: 0.75rem;
        justify-content: flex-end;
        padding: 0 2rem 2rem;
    }
    
    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9375rem;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
    }
    
    .btn-cancel {
        background: #f3f4f6;
        color: #6b7280;
    }
    
    .btn-cancel:hover {
        background: #e5e7eb;
    }
    
    .btn-primary {
        background: #374151;
        color: white;
    }
    
    .btn-primary:hover {
        background: #1f2937;
        transform: translateY(-1px);
    }
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Category management</h1>

        <!-- Bouton qui ouvre le modal -->
        <!-- x-data : a quoi sert ce x-data ici ?  : Permet d'initialiser les variables et les méthodes utilisées dans le composant Alpine.js  : avec Alpine est une framework JavaScript légère pour ajouter des comportements dynamiques aux éléments HTML sans écrire de JavaScript complexe. -->

        <button 
            x-data
            @click="$dispatch('open-create-category')"
            class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition shadow-sm flex items-center gap-2">
            New category
        </button>
    </div>

    <!-- Message quand aucune catégorie -->
    @if($categories->isEmpty())
        <div class="bg-white rounded-xl shadow p-12 text-center">
            <p class="text-gray-500 text-lg">No categories for the moment.</p>
            <p class="text-gray-400 mt-2">Create your first category to get started!</p>
        </div>
    @else
        <!-- Tableau des catégories -->
        <div class="bg-white shadow rounded-xl border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Name of the category
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Number of events
                        </th>
                        <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($categories as $categorie)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $categorie->nm_name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-600">{{ $categorie->events()->count() }}</div>
                        </td>
                        {{-- Actions --}}
                    <td class="px-6 py-4 text-right">
                        <div class="relative inline-block text-left" x-data="{ open: false }">
                            <!-- Bouton pour ouvrir les 3 points -->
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
                                 :class="{'bottom-full mb-2': {{ $loop->last || $loop->iteration > ($categories->count() - 1) ? 'true' : 'false' }}, 'top-full mt-2': !{{ $loop->last || $loop->iteration > ($categories->count() - 1) ? 'true' : 'false' }}}"
                                 class="absolute right-0 w-32 origin-top-right bg-white border border-gray-200 rounded-lg shadow-xl z-[100] ring-1 ring-black ring-opacity-5">
                                
                                <div class="py-1 px-1">
                                    <a href="{{ route('admin.categories.edit', $categorie->nm_id) }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 rounded-md transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $categorie->nm_id) }}" method="POST" onsubmit="return confirm('Confirm archive?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="flex w-full items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-md transition text-left">
                                            delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- MODAL DE CRÉATION -->
    <div 
        x-data="{ open: false }"
        x-show="open"
        x-on:open-create-category.window="open = true"
        x-on:close-create-category.window="open = false"
        x-on:keydown.escape.window="open = false"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4"
        style="display: none;"
    >
        <!-- Backdrop -->
        <div 
            class="modal-backdrop fixed inset-0" 
            @click="open = false"
        ></div>

        <!-- Modal Content -->
        <div 
            class="modal-content relative"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            @click.stop
        >
            <div class="modal-header">
                <h3 class="modal-title">Create a category</h3>
            </div>

            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <div class="modal-body">
                    <div>
                        <label for="nm_name" class="form-label">
                            Name of the category <span class="required">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="nm_name" 
                            id="nm_name" 
                            value="{{ old('nm_name') }}"
                            required
                            autofocus
                            class="form-input @error('nm_name') error @enderror"
                            placeholder="Ex: Concert, Conférence, Atelier..."
                        >
                        @error('nm_name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button 
                        type="button" 
                        @click="open = false"
                        class="btn btn-cancel"
                    >
                        Cancel
                    </button>
                    
                    <button type="submit" class="btn btn-primary">
                        Create
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

@if($errors->any())<!--any() → renvoie true s’il y a au moins une erreur.-->
<script>
    document.addEventListener('alpine:init', () => {//permet d’écouter l’événement d’initialisation d’Alpine.js.
        setTimeout(() => {//pour s’assurer que le DOM est complètement chargé avant de déclencher l’événement.
            window.dispatchEvent(new CustomEvent('open-create-category'));//dispatchEvent : permet de déclencher un événement personnalisé dans le navigateur. Ici, on crée un nouvel événement appelé open-create-category.
        }, 100);//délai 
    });
</script>
@endif

@if(session('success'))
<script>
    alert('{{ session('success') }}');
</script>
@endif
@endpush
@endsection