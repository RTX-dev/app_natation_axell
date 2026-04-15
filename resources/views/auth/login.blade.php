<x-guest-layout>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <div class="min-h-screen flex items-center justify-center bg-navy py-12 px-4 sm:px-6 lg:px-8">

        <div class="max-w-md w-full">

            <!-- Logo / Header -->
            <div class="text-center mb-8">
                <div class="inline-block p-4 bg-white/10 rounded-xl mb-6">
                    <svg class="w-16 h-16 text-white mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h1 class="font-display text-4xl text-white mb-2">
                    Bienvenue sur DeepBlue
                </h1>
                <p class="text-taupe text-base">
                    Connectez-vous pour accéder à votre espace
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')"/>

            <!-- Formulaire -->
            <div class="bg-white rounded-xl border border-taupe/30 overflow-hidden" style="box-shadow: var(--shadow-lg)">
                <div class="p-8">
                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">
                                EMAIL
                            </label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg placeholder-taupe transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)]"
                                placeholder="votre.email@exemple.com"
                            />
                            @error('email')
                            <p class="mt-2 text-sm text-coral">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Mot de passe -->
                        <div>
                            <label for="password" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">
                                MOT DE PASSE
                            </label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg placeholder-taupe transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)]"
                                placeholder="••••••••"
                            />
                            @error('password')
                            <p class="mt-2 text-sm text-coral">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit -->
                        <button
                            type="submit" onclick="logclic()"
                            class="w-full px-5 py-[10px] bg-navy text-white font-medium text-sm rounded-lg hover:bg-opacity-90 focus:outline-none focus:shadow-[0_0_0_3px_rgba(16,37,66,0.2)] transition-colors duration-150 flex items-center justify-center"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            Se connecter
                        </button>

                        <!-- Links -->
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-taupe/20">
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm text-navy hover:text-coral transition-colors duration-150">
                                    Mot de passe oublié ?
                                </a>
                            @endif
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="text-sm text-coral hover:underline transition-colors duration-150">
                                    Pas encore de compte ?
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- Footer décoratif -->
                <div class="bg-light px-8 py-4 border-t border-taupe/20">
                    <p class="text-center text-sm text-taupe flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                  clip-rule="evenodd"/>
                        </svg>
                        Connexion sécurisée SSL
                    </p>
                </div>
            </div>

        </div>
    </div>
</x-guest-layout>
