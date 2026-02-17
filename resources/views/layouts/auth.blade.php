<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>

     
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">

                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('events.index') }}" class="text-2xl font-bold text-purple-600">Event Planner</a>
                </div>

                <!-- Liens utilisateur -->
                <div class="flex items-center space-x-4">

                    @guest
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-purple-600">Login</a>
                        <a href="{{ route('register') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">Sign Up</a>
                    @else
                        <a href="{{  route('registrations.myRegistrations') }}" class="text-gray-600 hover:text-purple-600">My Inscriptions</a>

                        <!-- Dropdown utilisateur -->
                        <div x-data="{ open: false }" class="relative">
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
                                 class="absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-lg z-50 py-1 border border-gray-200">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 text-sm hover:bg-gray-100 truncate">
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endguest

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

    <!-- Footer -->
            <footer class="bg-indigo-900 text-white py-12">
                <div class="container mx-auto px-6">
                    <div class="text-center mb-8">
                        <h3 class="text-3xl font-bold mb-4">
                            Event <span class="text-purple-400">Planner</span>
                        </h3>
                    </div>
                    <div class="text-center text-sm text-gray-300">
                        <p>© Copyright 2026 EventPlanner</p>
                    </div>
                </div>
            </footer>
</body>
</html>





