<x-guest-layout>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <div
        class="min-h-screen flex items-center justify-center bg-gradient-to-br from-deepblue via-deepblue to-deepblueLight py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">

        {{-- Effet de vagues en arrière-plan --}}
        <div class="absolute inset-0 opacity-20">
            <svg class="absolute bottom-0 w-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 24 150 28"
                 preserveAspectRatio="none">
                <defs>
                    <path id="wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z"/>
                </defs>
                <g class="wave-animation">
                    <use href="#wave" x="48" y="0" fill="rgba(255,255,255,0.1)"/>
                    <use href="#wave" x="48" y="3" fill="rgba(255,255,255,0.2)"/>
                    <use href="#wave" x="48" y="5" fill="rgba(255,255,255,0.3)"/>
                </g>
            </svg>
        </div>

        {{-- Cercles décoratifs flottants --}}
        <div class="absolute top-20 left-10 w-72 h-72 bg-white/10 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-deepcoral/10 rounded-full blur-3xl animate-pulse"
             style="animation-delay: 1s;"></div>

        {{-- Carte de connexion --}}
        <div class="max-w-md w-full relative z-10">

            {{-- Logo / Header --}}
            <div class="text-center mb-8">
                <div class="inline-block p-4 bg-white/10 backdrop-blur-lg rounded-3xl mb-6 shadow-2xl">
                    <svg class="w-20 h-20 text-white mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h1 class="text-4xl font-extrabold text-white mb-2 tracking-tight">
                    Bienvenue sur DeepBlue
                </h1>
                <p class="text-blue-100 text-lg font-light">
                    Connectez-vous pour accéder à votre espace
                </p>
            </div>

            {{-- Session Status --}}
            <x-auth-session-status class="mb-4" :status="session('status')"/>

            {{-- Formulaire --}}
            <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl overflow-hidden border border-white/20">
                <div class="p-8 sm:p-10">
                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf

                        {{-- Email Address --}}
                        <div>
                            <label for="email" class="block text-sm font-bold text-gray-900 mb-2 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-deepblue" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                Email
                            </label>
                            <div class="relative">
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    class="w-full px-5 py-4 text-gray-900 bg-gray-50 border-2 border-gray-300 rounded-2xl focus:border-deepblue focus:ring-4 focus:ring-deepblueLight transition duration-300 placeholder-gray-400"
                                    placeholder="votre.email@exemple.com"
                                />
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                    </svg>
                                </div>
                            </div>
                            @error('email')
                            <div class="mt-2 flex items-center text-red-600 text-sm bg-red-50 px-3 py-2 rounded-xl">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                          clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div>
                            <label for="password" class="block text-sm font-bold text-gray-900 mb-2 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-deepblue" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                Mot de passe
                            </label>
                            <div class="relative">
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    class="w-full px-5 py-4 text-gray-900 bg-gray-50 border-2 border-gray-300 rounded-2xl focus:border-deepblue focus:ring-4 focus:ring-deepblueLight transition duration-300 placeholder-gray-400"
                                    placeholder="••••••••"
                                />
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </div>
                            </div>
                            @error('password')
                            <div class="mt-2 flex items-center text-red-600 text-sm bg-red-50 px-3 py-2 rounded-xl">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                          clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        {{-- Remember Me --}}
                        <div class="flex items-center justify-between">
                            <label for="remember_me" class="flex items-center cursor-pointer group">
                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    name="remember"
                                    class="w-5 h-5 text-deepblue border-2 border-gray-300 rounded-lg focus:ring-4 focus:ring-deepblueLight cursor-pointer transition"
                                >
                                <span
                                    class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900 transition">
                                    Se souvenir de moi
                                </span>
                            </label>
                        </div>

                        {{-- Submit Button --}}
                        <div>
                            <button
                                type="submit"
                                class="w-full px-6 py-4 bg-gradient-to-r from-deepblue to-deepblueLight text-white font-bold text-lg rounded-2xl shadow-xl hover:from-deepblue hover:to-deepblueLight focus:outline-none focus:ring-4 focus:ring-deepblueLight transform hover:scale-[1.02] transition duration-300 flex items-center justify-center"
                            >
                                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                </svg>
                                Se connecter
                            </button>
                        </div>

                        {{-- Links --}}
                        <div
                            class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t-2 border-gray-100">
                            @if (Route::has('password.request'))
                                <a
                                    href="{{ route('password.request') }}"
                                    class="text-sm font-medium text-deepblue hover:text-deepblueLight hover:underline transition flex items-center"
                                >
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Mot de passe oublié ?
                                </a>
                            @endif

                            @if (Route::has('register'))
                                <a
                                    href="{{ route('register') }}"
                                    class="text-sm font-medium text-deepcoral hover:text-deepcoral hover:underline transition flex items-center"
                                >
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                    </svg>
                                    Pas encore de compte ?
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                {{-- Footer décoratif --}}
                <div class="bg-gradient-to-r from-blue-50 to-teal-50 px-8 py-4 border-t border-gray-100">
                    <p class="text-center text-sm text-gray-600 flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2 text-deepblue" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                  clip-rule="evenodd"/>
                        </svg>
                        Connexion sécurisée SSL
                    </p>
                </div>
            </div>

            {{-- Info supplémentaire --}}
            <div class="mt-6 text-center">
                <p class="text-white/80 text-sm">
                    En vous connectant, vous acceptez nos conditions d'utilisation
                </p>
            </div>
        </div>
    </div>

    <style>
        @keyframes wave-animation {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        .wave-animation use {
            animation: wave-animation 15s cubic-bezier(0.36, 0.45, 0.63, 0.53) infinite;
        }

        .wave-animation use:nth-child(2) {
            animation-duration: 18s;
        }

        .wave-animation use:nth-child(3) {
            animation-duration: 21s;
        }
    </style>
</x-guest-layout>
