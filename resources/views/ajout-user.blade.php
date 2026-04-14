<x-app-layout>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="/script.js"></script>

    {{-- HERO --}}
    <div class="relative bg-navy pt-24 pb-20 mb-16 overflow-hidden">
        <div class="absolute bottom-0 left-0 right-0">
            <svg class="waves" xmlns="http://www.w3.org/2000/svg" viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
                <defs>
                    <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z"/>
                </defs>
                <g class="parallax">
                    <use href="#gentle-wave" x="48" y="0" fill="rgba(245,243,240,0.7)"/>
                    <use href="#gentle-wave" x="48" y="3" fill="rgba(245,243,240,0.5)"/>
                    <use href="#gentle-wave" x="48" y="5" fill="rgba(245,243,240,0.3)"/>
                    <use href="#gentle-wave" x="48" y="7" fill="#F5F3F0"/>
                </g>
            </svg>
        </div>

        <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
            <div class="inline-block p-2 bg-white/10 rounded-xl mb-6">
                <svg class="w-16 h-16 text-white mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
            </div>
            <h1 class="font-display text-4xl sm:text-5xl text-white mb-4">Créer un utilisateur</h1>
            <p class="text-taupe text-lg max-w-2xl mx-auto">Ajoutez un nouveau sportif ou coach à la plateforme</p>
        </div>

        <style>
            #suggestions-adresse { position: absolute; z-index: 100; width: 100%; background: white; border: 1.5px solid #B3A394; border-top: none; border-radius: 0 0 8px 8px; box-shadow: var(--shadow-md); max-height: 220px; overflow-y: auto; }
            #suggestions-adresse li { padding: 10px 14px; cursor: pointer; font-size: 0.95rem; color: #102542; border-bottom: 1px solid #F5F3F0; }
            #suggestions-adresse li:hover { background-color: #F5F3F0; }
        </style>
    </div>

    {{-- CONTENU --}}
    <div class="bg-light min-h-screen pb-20 -mt-32">
        <div class="max-w-4xl mx-auto px-4 relative z-20">

            <div class="bg-white rounded-xl border border-taupe/30 overflow-hidden" style="box-shadow: var(--shadow-md)">

                {{-- ALERTES --}}
                @if (session('success'))
                    <div class="m-6 bg-light border-l-4 border-navy rounded-lg p-4">
                        <p class="text-navy font-medium">{{ session('success') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="m-6 bg-light border-l-4 border-coral rounded-lg p-4">
                        <p class="font-medium text-navy mb-2">Il y a des erreurs dans le formulaire :</p>
                        <ul class="list-disc list-inside text-coral text-[13px] space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORMULAIRE --}}
                <div class="p-8">
                    <form method="POST" action="{{ route('users.store') }}" class="space-y-8">
                        @csrf

                        {{-- Informations personnelles --}}
                        <div>
                            <h3 class="text-base font-medium text-navy mb-6 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-taupe" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Informations personnelles
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="name" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">NOM <span class="text-coral">*</span></label>
                                    <input type="text" id="name" name="name" required value="{{ old('name') }}"
                                           class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg placeholder-taupe transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)]"
                                           placeholder="Dupont">
                                </div>
                                <div>
                                    <label for="prenom" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">PRÉNOM <span class="text-coral">*</span></label>
                                    <input type="text" id="prenom" name="prenom" required value="{{ old('prenom') }}"
                                           class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg placeholder-taupe transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)]"
                                           placeholder="Jean">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                                <div>
                                    <label for="email" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">EMAIL <span class="text-coral">*</span></label>
                                    <input type="email" id="email" name="email" required value="{{ old('email') }}"
                                           class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg placeholder-taupe transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)]"
                                           placeholder="jean.dupont@exemple.fr">
                                </div>
                                <div>
                                    <label for="numero_de_telephone" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">TÉLÉPHONE</label>
                                    <input type="tel" id="numero_de_telephone" name="numero_de_telephone" value="{{ old('numero_de_telephone') }}"
                                           class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg placeholder-taupe transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)]"
                                           placeholder="06 12 34 56 78">
                                </div>
                            </div>
                        </div>

                        {{-- Rôle --}}
                        <div>
                            <h3 class="text-base font-medium text-navy mb-6 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-taupe" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                Rôle <span class="text-coral ml-1">*</span>
                            </h3>
                            <div class="relative">
                                <select id="role_id" name="role_id" required
                                        class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)] appearance-none cursor-pointer">
                                    <option value="">-- Choisir un rôle --</option>
                                    <option value="2" {{ old('role_id') == 2 ? 'selected' : '' }}>Coach</option>
                                    <option value="1" {{ old('role_id') == 1 ? 'selected' : '' }}>Sportif</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                    <svg class="w-5 h-5 text-taupe" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Adresse --}}
                        <div>
                            <h3 class="text-base font-medium text-navy mb-6 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-taupe" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Adresse postale
                            </h3>
                            <div class="relative mb-4">
                                <label for="adresse" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">RECHERCHER UNE ADRESSE</label>
                                <input type="text" id="adresse" name="adresse" value="{{ old('adresse') }}" autocomplete="off"
                                       class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg placeholder-taupe transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)]"
                                       placeholder="Ex: 10 rue de la Paix, Paris">
                                <ul id="suggestions-adresse" class="hidden"></ul>
                                @error('adresse') <span class="text-coral text-[13px] mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="complement_adresse" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">COMPLÉMENT D'ADRESSE</label>
                                <input type="text" id="complement_adresse" name="complement_adresse" value="{{ old('complement_adresse') }}"
                                       class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg placeholder-taupe transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)]"
                                       placeholder="Appartement, bâtiment, étage...">
                            </div>
                        </div>

                        {{-- Mot de passe --}}
                        <div>
                            <h3 class="text-base font-medium text-navy mb-6 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-taupe" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                </svg>
                                Sécurité
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="password" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">MOT DE PASSE <span class="text-coral">*</span></label>
                                    <input type="password" id="password" name="password" required
                                           class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg placeholder-taupe transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)]"
                                           placeholder="••••••••">
                                </div>
                                <div>
                                    <label for="password_confirmation" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">CONFIRMER <span class="text-coral">*</span></label>
                                    <input type="password" id="password_confirmation" name="password_confirmation" required
                                           class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg placeholder-taupe transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)]"
                                           placeholder="••••••••">
                                </div>
                            </div>
                        </div>

                        {{-- BOUTONS --}}
                        <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-taupe/20">
                            <a href="{{ route('dashboard') }}"
                               class="w-full sm:w-auto px-6 py-[10px] bg-transparent text-navy border border-navy rounded-lg font-medium text-sm hover:bg-navy hover:text-white transition-colors duration-150 flex items-center justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                Annuler
                            </a>
                            <button type="submit"
                                    class="w-full sm:w-auto px-6 py-[10px] bg-navy text-white rounded-lg font-medium text-sm hover:bg-opacity-90 transition-colors duration-150 flex items-center justify-center" style="box-shadow: var(--shadow-sm)">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                </svg>
                                Créer l'utilisateur
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- INFO --}}
            <div class="mt-8 bg-white border-l-4 border-navy rounded-xl p-6" style="box-shadow: var(--shadow-sm)">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-taupe mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <h3 class="font-medium text-navy mb-2">Bon à savoir</h3>
                        <p class="text-taupe text-[13px] leading-relaxed">
                            Un <strong class="text-navy">Coach</strong> peut créer des programmes d'entraînement et suivre des sportifs.<br>
                            Un <strong class="text-navy">Sportif</strong> peut se voir assigner des programmes et être suivi par un coach.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- SCRIPT AUTOCOMPLÉTION --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const input = document.getElementById("adresse");
            const suggestions = document.getElementById("suggestions-adresse");

            input.addEventListener("input", async function () {
                const query = this.value.trim();
                if (query.length < 3) {
                    suggestions.classList.add("hidden");
                    suggestions.innerHTML = "";
                    return;
                }
                const res = await fetch(`https://api-adresse.data.gouv.fr/search/?q=${encodeURIComponent(query)}&limit=5`);
                const data = await res.json();
                suggestions.innerHTML = "";
                if (data.features.length === 0) {
                    suggestions.classList.add("hidden");
                    return;
                }
                data.features.forEach(feature => {
                    const li = document.createElement("li");
                    li.textContent = feature.properties.label;
                    li.addEventListener("click", function () {
                        input.value = feature.properties.label;
                        suggestions.classList.add("hidden");
                        suggestions.innerHTML = "";
                    });
                    suggestions.appendChild(li);
                });
                suggestions.classList.remove("hidden");
            });

            document.addEventListener("click", function (e) {
                if (e.target !== input) {
                    suggestions.classList.add("hidden");
                }
            });
        });
    </script>

</x-app-layout>
