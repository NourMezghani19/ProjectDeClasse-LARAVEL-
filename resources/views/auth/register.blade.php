<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up to Event Planner</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full antialiased">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- GAUCHE : même image + overlay sombre -->
        <div class="relative hidden lg:flex lg:w-1/2 bg-cover bg-center"
             style="background-image: url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&q=80&w=2000');">
            
            <!-- Overlay violet foncé (inchangé) -->
            <div class="absolute inset-0 bg-gradient-to-br from-purple-900/65 via-indigo-900/55 to-purple-950/65"></div>
            
            <!-- Texte blanc centré -->
            <div class="relative z-10 flex flex-col items-center justify-center w-full px-10 md:px-16 text-center text-white">
                <h1 class="text-5xl md:text-6xl font-bold mb-5 tracking-tight drop-shadow-md">
                    Event Planner
                </h1>
                <p class="text-2xl md:text-3xl font-light mb-6 drop-shadow">
                    Sign Up
                </p>
                <p class="text-lg md:text-xl max-w-lg opacity-95 leading-relaxed drop-shadow-sm">
                    Welcome back! To keep connected with us please provide us with your information.
                </p>
            </div>
        </div>

        <!-- DROITE : formulaire CLAIR & lumineux -->
        <div class="flex-1 flex items-center justify-center p-6 lg:p-12 bg-white">
            <div class="w-full max-w-lg space-y-10">

                <!-- Titre mobile -->
                <div class="text-center lg:hidden">
                    <h2 class="text-4xl font-bold text-gray-900">Sign Up to Event Planner</h2>
                    <p class="mt-3 text-gray-600">Create your account now</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-7">
                    @csrf

                    <!-- Nom -->
                    <div>
                        <label for="nm_name" class="block text-sm font-semibold text-gray-700 uppercase tracking-wider mb-2">
                            Your Name
                        </label>
                        <input id="nm_name" name="nm_name" type="text" required autofocus
                               class="block w-full rounded-2xl border border-gray-200 px-5 py-4 text-gray-900 placeholder-gray-400 
                                      focus:border-indigo-400 focus:ring-2 focus:ring-indigo-300/50 
                                      bg-white shadow-sm transition duration-150"
                               placeholder="Enter your full name" value="{{ old('nm_name') }}">
                        @error('nm_name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="nm_email" class="block text-sm font-semibold text-gray-700 uppercase tracking-wider mb-2">
                            Your Email
                        </label>
                        <input id="nm_email" name="nm_email" type="email" autocomplete="email" required
                               class="block w-full rounded-2xl border border-gray-200 px-5 py-4 text-gray-900 placeholder-gray-400 
                                      focus:border-indigo-400 focus:ring-2 focus:ring-indigo-300/50 
                                      bg-white shadow-sm transition duration-150"
                               placeholder="hello@example.com" value="{{ old('nm_email') }}">
                        @error('nm_email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="nm_password" class="block text-sm font-semibold text-gray-700 uppercase tracking-wider mb-2">
                            Password
                        </label>
                        <input id="nm_password" name="nm_password" type="password" required
                               class="block w-full rounded-2xl border border-gray-200 px-5 py-4 text-gray-900 placeholder-gray-400 
                                      focus:border-indigo-400 focus:ring-2 focus:ring-indigo-300/50 
                                      bg-white shadow-sm transition duration-150"
                               placeholder="••••••••">
                        @error('nm_password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="nm_password_confirmation" class="block text-sm font-semibold text-gray-700 uppercase tracking-wider mb-2">
                            Confirm Password
                        </label>
                        <input id="nm_password_confirmation" name="nm_password_confirmation" type="password" required
                               class="block w-full rounded-2xl border border-gray-200 px-5 py-4 text-gray-900 placeholder-gray-400 
                                      focus:border-indigo-400 focus:ring-2 focus:ring-indigo-300/50 
                                      bg-white shadow-sm transition duration-150"
                               placeholder="••••••••">
                        @error('nm_password_confirmation') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Bouton clair & moderne -->
                    <div>
                        <button type="submit"
                                class="group relative w-full flex justify-center py-4 px-8 border border-transparent text-base font-semibold 
                                       rounded-2xl text-white bg-indigo-600 hover:bg-indigo-700 
                                       focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-400 
                                       transition duration-200 shadow-md hover:shadow-lg">
                            Sign Up
                        </button>
                    </div>

                    <!-- Lien Sign In -->
                    <div class="text-center text-base pt-2">
                        <span class="text-gray-600">Already have an account? </span>
                        <a href="{{ route('login') }}" 
                           class="font-semibold text-indigo-600 hover:text-indigo-800 transition">
                            Sign In
                        </a>
                    </div>
                </form>

            </div>
        </div>

    </div>

</body>
</html>






