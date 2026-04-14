<x-app-layout>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- HERO --}}
    <div class="relative bg-navy pt-24 pb-20 mb-16 overflow-hidden">
        <div class="absolute bottom-0 left-0 right-0">
            <svg class="waves" xmlns="http://www.w3.org/2000/svg" viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
                <defs>
                    <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
                </defs>
                <g class="parallax">
                    <use href="#gentle-wave" x="48" y="0" fill="rgba(245,243,240,0.7)" />
                    <use href="#gentle-wave" x="48" y="3" fill="rgba(245,243,240,0.5)" />
                    <use href="#gentle-wave" x="48" y="5" fill="rgba(245,243,240,0.3)" />
                    <use href="#gentle-wave" x="48" y="7" fill="#F5F3F0" />
                </g>
            </svg>
        </div>

        <div class="max-w-3xl mx-auto px-4 text-center relative z-10">
            <div class="inline-block p-2 bg-white/10 rounded-xl mb-6">
                <svg class="w-16 h-16 text-white mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
            </div>
            <h1 class="font-display text-4xl text-white mb-4">Créer un Exercice</h1>
            <p class="text-taupe text-lg">Ajoutez un nouvel exercice à la bibliothèque d'entraînement</p>
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-4 pb-20 -mt-6">

        {{-- Messages --}}
        @if (session('success'))
            <div class="mb-6 bg-white border-l-4 border-navy text-navy px-6 py-4 rounded-xl" style="box-shadow: var(--shadow-sm)">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3 text-navy" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-medium">L'exercice a été créé avec succès !</span>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 bg-white border-l-4 border-coral text-navy px-6 py-4 rounded-xl" style="box-shadow: var(--shadow-sm)">
                <div class="flex items-start">
                    <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0 text-coral" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <ul class="list-disc list-inside space-y-1 text-[13px] text-coral">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Formulaire --}}
        <div class="bg-white rounded-xl border border-taupe/30 overflow-hidden" style="box-shadow: var(--shadow-md)">
            <div class="card-header flex items-center space-x-3">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <h2 class="text-base font-medium text-white">Informations de l'exercice</h2>
            </div>

            <form method="POST" action="/ajout-exercice" class="p-8 space-y-6">
                @csrf

                {{-- Nom --}}
                <div>
                    <label for="nom_exercice" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">
                        NOM DE L'EXERCICE <span class="text-coral">*</span>
                    </label>
                    <input
                        type="text"
                        id="nom_exercice"
                        name="nom_exercice"
                        value="{{ old('nom_exercice') }}"
                        placeholder="Ex: Crawl technique 400m"
                        required
                        class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg placeholder-taupe transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)]"
                    />
                </div>

                {{-- Durée + Type --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="duree" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">
                            DURÉE (MINUTES)
                        </label>
                        <input
                            type="number"
                            id="duree"
                            name="duree"
                            min="1"
                            max="300"
                            value="{{ old('duree') }}"
                            placeholder="30"
                            class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg placeholder-taupe transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)]"
                        />
                    </div>

                    <div>
                        <label for="type_exercice" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">
                            TYPE D'EXERCICE <span class="text-coral">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="type_exercice"
                                name="type_exercice"
                                required
                                class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)] appearance-none cursor-pointer"
                            >
                                <option value="" disabled selected>Sélectionnez un type</option>
                                <optgroup label="Technique & Nage">
                                    <option value="crawl-technique" {{ old('type_exercice') == 'crawl-technique' ? 'selected' : '' }}>Crawl - Technique</option>
                                    <option value="dos-technique" {{ old('type_exercice') == 'dos-technique' ? 'selected' : '' }}>Dos - Technique</option>
                                    <option value="brasse-technique" {{ old('type_exercice') == 'brasse-technique' ? 'selected' : '' }}>Brasse - Technique</option>
                                    <option value="papillon-technique" {{ old('type_exercice') == 'papillon-technique' ? 'selected' : '' }}>Papillon - Technique</option>
                                    <option value="virages" {{ old('type_exercice') == 'virages' ? 'selected' : '' }}>Virages & Coulées</option>
                                    <option value="departs" {{ old('type_exercice') == 'departs' ? 'selected' : '' }}>Départs</option>
                                </optgroup>
                                <optgroup label="Cardio & Endurance">
                                    <option value="endurance-aerobic" {{ old('type_exercice') == 'endurance-aerobic' ? 'selected' : '' }}>Endurance aérobie</option>
                                    <option value="seuil-lactique" {{ old('type_exercice') == 'seuil-lactique' ? 'selected' : '' }}>Seuil lactique</option>
                                    <option value="vo2max" {{ old('type_exercice') == 'vo2max' ? 'selected' : '' }}>VO2 Max</option>
                                    <option value="sprints" {{ old('type_exercice') == 'sprints' ? 'selected' : '' }}>Sprints anaérobies</option>
                                    <option value="pyramides" {{ old('type_exercice') == 'pyramides' ? 'selected' : '' }}>Pyramides</option>
                                </optgroup>
                                <optgroup label="Renforcement musculaire">
                                    <option value="muscu-sec" {{ old('type_exercice') == 'muscu-sec' ? 'selected' : '' }}>Musculation à sec</option>
                                    <option value="elastiques" {{ old('type_exercice') == 'elastiques' ? 'selected' : '' }}>Travail aux élastiques</option>
                                    <option value="palmes" {{ old('type_exercice') == 'palmes' ? 'selected' : '' }}>Travail avec palmes</option>
                                    <option value="plaquettes" {{ old('type_exercice') == 'plaquettes' ? 'selected' : '' }}>Travail aux plaquettes</option>
                                    <option value="pull-buoy" {{ old('type_exercice') == 'pull-buoy' ? 'selected' : '' }}>Pull-buoy</option>
                                    <option value="gainage" {{ old('type_exercice') == 'gainage' ? 'selected' : '' }}>Gainage & Core</option>
                                </optgroup>
                                <optgroup label="Spécifique">
                                    <option value="hypoxie" {{ old('type_exercice') == 'hypoxie' ? 'selected' : '' }}>Hypoxie</option>
                                    <option value="nage-complete" {{ old('type_exercice') == 'nage-complete' ? 'selected' : '' }}>Nage complète</option>
                                    <option value="jambes" {{ old('type_exercice') == 'jambes' ? 'selected' : '' }}>Battements de jambes</option>
                                    <option value="bras" {{ old('type_exercice') == 'bras' ? 'selected' : '' }}>Bras seulement</option>
                                    <option value="recuperation" {{ old('type_exercice') == 'recuperation' ? 'selected' : '' }}>Récupération active</option>
                                </optgroup>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                <svg class="w-5 h-5 text-taupe" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">
                        DESCRIPTION
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        placeholder="Décrivez le déroulé de l'exercice..."
                        class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg placeholder-taupe transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)] resize-none"
                    >{{ old('description') }}</textarea>
                </div>

                {{-- Objectifs --}}
                <div>
                    <label for="objectifs" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">
                        OBJECTIFS
                    </label>
                    <textarea
                        id="objectifs"
                        name="objectifs"
                        rows="2"
                        placeholder="Technique, endurance, vitesse..."
                        class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg placeholder-taupe transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)] resize-none"
                    >{{ old('objectifs') }}</textarea>
                    <p class="text-[11px] text-taupe mt-1">Optionnel — aide à structurer l'entraînement</p>
                </div>

                {{-- Notes --}}
                <div>
                    <label for="notes" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">
                        NOTES & CONSIGNES
                    </label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="2"
                        placeholder="Matériel nécessaire, variantes, consignes spécifiques..."
                        class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg placeholder-taupe transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)] resize-none"
                    >{{ old('notes') }}</textarea>
                    <p class="text-[11px] text-taupe mt-1">Optionnel — informations complémentaires</p>
                </div>

                {{-- Boutons --}}
                <div class="flex gap-4 pt-2 border-t border-taupe/20">
                    <a href="{{ url()->previous() }}"
                       class="flex-1 text-center px-5 py-[10px] bg-transparent text-navy border border-navy font-medium text-sm rounded-lg hover:bg-navy hover:text-white transition-colors duration-150">
                        Annuler
                    </a>
                    <button type="submit"
                            class="flex-1 px-5 py-[10px] bg-navy text-white font-medium text-sm rounded-lg hover:bg-opacity-90 transition-colors duration-150" style="box-shadow: var(--shadow-sm)">
                        Créer l'exercice
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-app-layout>
