<x-app-layout>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="/script.js"></script>

    {{-- HERO / HEADER avec vagues --}}
    <div class="relative bg-gradient-to-br from-blue-600 via-blue-700 to-blue-900 pt-24 pb-20 mb-16 overflow-hidden">
        <div class="absolute bottom-0 left-0 right-0">
            <svg class="waves" xmlns="http://www.w3.org/2000/svg" viewBox="0 24 150 28" preserveAspectRatio="none"
                 shape-rendering="auto">
                <defs>
                    <path id="gentle-wave"
                          d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z"/>
                </defs>
                <g class="parallax">
                    <use href="#gentle-wave" x="48" y="0" fill="rgba(255,255,255,0.7)"/>
                    <use href="#gentle-wave" x="48" y="3" fill="rgba(255,255,255,0.5)"/>
                    <use href="#gentle-wave" x="48" y="5" fill="rgba(255,255,255,0.3)"/>
                    <use href="#gentle-wave" x="48" y="7" fill="#f9fafb"/>
                </g>
            </svg>
        </div>

        <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
            <div class="inline-block p-2 bg-white/10 backdrop-blur-sm rounded-2xl mb-6">
                <svg class="w-16 h-16 text-white mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
            </div>
            <h1 class="text-5xl sm:text-6xl font-extrabold text-white mb-4 tracking-tight">
                Créer un utilisateur
            </h1>
            <p class="text-blue-100 text-xl max-w-2xl mx-auto font-light">
                Ajoutez un nouveau sportif ou coach à la plateforme
            </p>
        </div>

        <style>
            .waves {
                position: relative;
                width: 100%;
                height: 15vh;
                margin-bottom: -7px;
                min-height: 100px;
                max-height: 150px;
            }

            #suggestions-adresse {
                position: absolute;
                z-index: 100;
                width: 100%;
                background: white;
                border: 2px solid #3b82f6;
                border-top: none;
                border-radius: 0 0 12px 12px;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
                max-height: 220px;
                overflow-y: auto;
            }

            #suggestions-adresse li {
                padding: 12px 16px;
                cursor: pointer;
                font-size: 0.95rem;
                color: #374151;
                border-bottom: 1px solid #f3f4f6;
            }

            #suggestions-adresse li:hover {
                background-color: #eff6ff;
                color: #1d4ed8;
            }
        </style>
    </div>

    {{-- CONTENU PRINCIPAL --}}
    <div class="bg-gray-50 min-h-screen pb-20 -mt-32">
        <div class="max-w-4xl mx-auto px-4 relative z-20">

            {{-- CARTE PRINCIPALE --}}
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

                {{-- ALERTES --}}
                @if (session('success'))
                    <div class="m-6 bg-green-50 border-l-4 border-green-500 rounded-xl p-4">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                      clip-rule="evenodd"/>
                            </svg>
                            <p class="text-green-800 font-medium">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="m-6 bg-red-50 border-l-4 border-red-500 rounded-xl p-4">
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-red-500 mr-3 flex-shrink-0" fill="currentColor"
                                 viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                      clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="font-medium text-red-800">Il y a des erreurs dans le formulaire :</p>
                                <ul class="mt-2 list-disc list-inside text-red-700 text-sm">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- FORMULAIRE --}}
                <div class="p-8">
                    <form method="POST" action="{{ route('users.store') }}" class="space-y-8">
                        @csrf

                        {{-- Informations personnelles --}}
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Informations personnelles
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {{-- Nom --}}
                                <div>
                                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Nom <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="name" name="name" required
                                           value="{{ old('name') }}"
                                           class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition duration-300 hover:border-blue-400"
                                           placeholder="Dupont">
                                </div>

                                {{-- Prénom --}}
                                <div>
                                    <label for="prenom" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Prénom <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="prenom" name="prenom" required
                                           value="{{ old('prenom') }}"
                                           class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition duration-300 hover:border-blue-400"
                                           placeholder="Jean">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                                {{-- Email --}}
                                <div>
                                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Email <span class="text-red-500">*</span>
                                    </label>
                                    <input type="email" id="email" name="email" required
                                           value="{{ old('email') }}"
                                           class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition duration-300 hover:border-blue-400"
                                           placeholder="jean.dupont@exemple.fr">
                                </div>

                                {{-- Téléphone --}}
                                <div>
                                    <label for="numero_de_telephone"
                                           class="block text-sm font-semibold text-gray-700 mb-2">
                                        Numéro de téléphone
                                    </label>
                                    <input type="tel" id="numero_de_telephone" name="numero_de_telephone"
                                           value="{{ old('numero_de_telephone') }}"
                                           class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition duration-300 hover:border-blue-400"
                                           placeholder="06 12 34 56 78">
                                </div>
                            </div>
                        </div>

                        {{-- Rôle --}}
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                Rôle <span class="text-red-500">*</span>
                            </h3>

                            <div class="relative">
                                <select id="role_id" name="role_id" required
                                        class="w-full px-5 py-4 text-lg rounded-2xl border-2 border-gray-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition duration-300 appearance-none bg-white shadow-sm hover:border-blue-400 cursor-pointer">
                                    <option value="">-- Choisir un rôle --</option>
                                    <option value="2" {{ old('role_id') == 2 ? 'selected' : '' }}>👨‍🏫 Coach</option>
                                    <option value="1" {{ old('role_id') == 1 ? 'selected' : '' }}>🏊 Sportif</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- ADRESSE POSTALE --}}
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Adresse postale
                            </h3>

                            {{-- Champ recherche avec autocomplétion --}}
                            <div class="relative mb-4">
                                <label for="adresse" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Rechercher une adresse
                                </label>
                                <input type="text" id="adresse" name="adresse"
                                       value="{{ old('adresse') }}"
                                       autocomplete="off"
                                       class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition duration-300 hover:border-blue-400"
                                       placeholder="Ex: 10 rue de la Paix, Paris">
                                <ul id="suggestions-adresse" class="hidden"></ul>
                                @error('adresse') <span
                                    class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>

                            {{-- Complément d'adresse --}}
                            <div>
                                <label for="complement_adresse" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Complément d'adresse
                                </label>
                                <input type="text" id="complement_adresse" name="complement_adresse"
                                       value="{{ old('complement_adresse') }}"
                                       class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition duration-300 hover:border-blue-400"
                                       placeholder="Appartement, bâtiment, étage...">
                            </div>
                        </div>

                        {{-- Mot de passe --}}
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                </svg>
                                Sécurité
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Mot de passe <span class="text-red-500">*</span>
                                    </label>
                                    <input type="password" id="password" name="password" required
                                           class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition duration-300 hover:border-blue-400"
                                           placeholder="••••••••">
                                </div>

                                <div>
                                    <label for="password_confirmation"
                                           class="block text-sm font-semibold text-gray-700 mb-2">
                                        Confirmer le mot de passe <span class="text-red-500">*</span>
                                    </label>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                           required
                                           class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition duration-300 hover:border-blue-400"
                                           placeholder="••••••••">
                                </div>
                            </div>
                        </div>

                        {{-- BOUTONS D'ACTION --}}
                        <div
                            class="flex flex-col sm:flex-row items-center justify-end space-y-3 sm:space-y-0 sm:space-x-4 pt-6 border-t-2 border-gray-100">
                            <a href="{{ route('dashboard') }}"
                               class="w-full sm:w-auto px-8 py-4 bg-gray-100 text-gray-700 rounded-2xl font-semibold text-lg hover:bg-gray-200 transition duration-300 flex items-center justify-center shadow-sm hover:shadow-md">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                Annuler
                            </a>
                            <button type="submit"
                                    class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-2xl font-bold text-lg hover:from-blue-700 hover:to-blue-800 transition duration-300 flex items-center justify-center shadow-lg hover:shadow-xl transform hover:scale-105">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                </svg>
                                Créer l'utilisateur
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- INFO SUPPLÉMENTAIRE --}}
            <div class="mt-8 bg-blue-50 border-l-4 border-blue-500 rounded-xl p-6 shadow-sm">
                <div class="flex items-start">
                    <svg class="w-6 h-6 text-blue-600 mr-3 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                              clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <h3 class="font-bold text-blue-900 mb-2">💡 Bon à savoir</h3>
                        <p class="text-blue-800 text-sm leading-relaxed">
                            Un <strong>Coach</strong> peut créer des programmes d'entraînement et suivre des
                            sportifs.<br>
                            Un <strong>Sportif</strong> peut se voir assigner des programmes et être suivi par un coach.
    
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- SCRIPT AUTOCOMPLÉTION ADRESSE --}}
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

            // Fermer les suggestions si on clique ailleurs
            document.addEventListener("click", function (e) {
                if (e.target !== input) {
                    suggestions.classList.add("hidden");
                }
            });
        });
    </script>

</x-app-layout>
