<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    <!-- Navbar Admin -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">

                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('admin.events.index') }}" class="text-2xl font-bold text-purple-600">Event Planner</a>
                </div>

                <!-- Liens admin + dropdown utilisateur -->
                <div class="flex items-center space-x-4">

                    <a href="{{ route('admin.events.index') }}" class="text-gray-600 hover:text-purple-600">Events</a>
                    <a href="{{ route('admin.categories.index') }}" class="text-gray-600 hover:text-purple-600">Category</a>
               

                    <!-- Dropdown utilisateur -->
                    @auth
                    <div x-data="{ open: false }" class="relative">
                        <!-- Bouton du dropdown -->
                        <button @click="open = !open"
                                class="flex items-center text-gray-700 hover:text-purple-600 font-medium text-sm truncate max-w-[150px]">
                            {{ auth()->user()->nm_name }}
                            <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Menu déroulant -->
                        <div x-show="open" @click.outside="open = false"
                            x-transition
                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-50 py-1 border border-gray-200">
                            
                            <!-- Liens -->
                            <a href="{{ route('admin.users.show', auth()->user()) }}"
                            class="block px-4 py-2 text-gray-700 text-sm hover:bg-gray-100 truncate">
                                View Profil
                            </a>

                           <a href="{{ route('admin.registrations.index') }}"
                                class="block px-4 py-2 text-gray-700 text-sm hover:bg-gray-100 truncate">
                                    Inscription of Users
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full text-left px-4 py-2 text-gray-700 text-sm hover:bg-gray-100 truncate">
                                    Déconnexion
                                </button>
                            </form>
                        </div>
                    </div>
                    @endauth


                </div>
            </div>
        </div>
    </nav>

    <!-- Messages flash -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                {{ session('error') }}
            </div>
        @endif
    </div>

    <!-- Contenu principal -->
    <main class="flex-grow">
        @yield('content')
    </main>

   
</body>
</html>





