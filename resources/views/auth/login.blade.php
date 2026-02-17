<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In to Event Planner</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full antialiased">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- GAUCHE : Image ambiance événement / conférence -->
        <div class="relative hidden lg:flex lg:w-1/2 bg-cover bg-center"
             style="background-image: url('https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&q=80&w=2000');">
            
            <!-- Overlay violet foncé semi-transparent (cohérent avec register) -->
            <div class="absolute inset-0 bg-gradient-to-br from-purple-900/65 via-indigo-900/55 to-purple-950/65"></div>
            
            <!-- Texte centré blanc -->
            <div class="relative z-10 flex flex-col items-center justify-center w-full px-10 md:px-16 text-center text-white">
                <h1 class="text-5xl md:text-6xl font-bold mb-5 tracking-tight drop-shadow-md">
                    Event Planner
                </h1>
                <p class="text-3xl md:text-4xl font-light mb-6 drop-shadow">
                    Hello Friend
                </p>
                <p class="text-lg md:text-xl max-w-lg opacity-95 leading-relaxed drop-shadow-sm">
                    To keep connected with us please provide us with your information.
                </p>
            </div>
        </div>

        <!-- DROITE : Formulaire clair & lumineux (même style que register) -->
        <div class="flex-1 flex items-center justify-center p-6 lg:p-12 bg-white">
            <div class="w-full max-w-lg space-y-10">

                <!-- Titre mobile -->
                <div class="text-center lg:hidden">
                    <h2 class="text-4xl font-bold text-gray-900">Sign In to Event Planner</h2>
                    <p class="mt-3 text-gray-600">Welcome back! Log in to your account</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-7">
                    @csrf <!-- Protection CSRF -->

                    <!-- Email -->
                    <div>
                        <label for="nm_email" class="block text-sm font-semibold text-gray-700 uppercase tracking-wider mb-2">
                            Your Email
                        </label>
                        <input id="nm_email" name="nm_email" type="email" autocomplete="email" required autofocus
                               class="block w-full rounded-2xl border border-gray-200 px-5 py-4 text-gray-900 placeholder-gray-400 
                                      focus:border-indigo-400 focus:ring-2 focus:ring-indigo-300/50 
                                      bg-white shadow-sm transition duration-150"
                               placeholder="Enter your email" value="{{ old('nm_email') }}">
                        @error('nm_email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label for="nm_password" class="block text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                Password
                            </label>
                          
                        </div>
                        <input id="nm_password" name="nm_password" type="password" autocomplete="current-password" required
                               class="block w-full rounded-2xl border border-gray-200 px-5 py-4 text-gray-900 placeholder-gray-400 
                                      focus:border-indigo-400 focus:ring-2 focus:ring-indigo-300/50 
                                      bg-white shadow-sm transition duration-150"
                               placeholder="••••••••">
                        @error('nm_password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Bouton Sign In -->
                    <div>
                        <button type="submit"
                                class="group relative w-full flex justify-center py-4 px-8 border border-transparent text-base font-semibold 
                                       rounded-2xl text-white bg-indigo-600 hover:bg-indigo-700 
                                       focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-400 
                                       transition duration-200 shadow-md hover:shadow-lg">
                            Sign In
                        </button>
                    </div>

                    <!-- Lien Sign Up -->
                    <div class="text-center text-base pt-2">
                        <span class="text-gray-600">Don't have an account? </span>
                        <a href="{{ route('register') }}" 
                           class="font-semibold text-indigo-600 hover:text-indigo-800 transition">
                            Sign Up
                        </a>
                    </div>
                </form>

            </div>
        </div>

    </div>

</body>
</html>