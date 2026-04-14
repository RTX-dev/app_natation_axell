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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <h1 class="font-display text-4xl text-white mb-4">
                {{ isset($programme) ? 'Modifier' : 'Créer' }} un Programme
            </h1>
            <p class="text-taupe text-lg">Planifiez un entraînement structuré pour vos sportifs</p>
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-4 pb-20 -mt-6">

        {{-- Messages --}}
        @if (session('error'))
            <div class="mb-6 bg-white border-l-4 border-coral text-navy px-6 py-4 rounded-xl" style="box-shadow: var(--shadow-sm)">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        @if (session('success'))
            <div class="mb-6 bg-white border-l-4 border-navy text-navy px-6 py-4 rounded-xl" style="box-shadow: var(--shadow-sm)">
                <p class="font-medium">Le programme a été enregistré avec succès !</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 bg-white border-l-4 border-coral rounded-xl px-6 py-4" style="box-shadow: var(--shadow-sm)">
                <h4 class="font-medium text-navy mb-2">Erreurs dans le formulaire</h4>
                <ul class="list-disc list-inside space-y-1 text-[13px] text-coral">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Formulaire --}}
        <div class="bg-white rounded-xl border border-taupe/30 overflow-hidden" style="box-shadow: var(--shadow-md)">
            <div class="card-header flex items-center space-x-3">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <h2 class="text-base font-medium text-white">Informations du programme</h2>
            </div>

            <form method="POST" action="{{ isset($programme) ? '/modifier-programme' : '/ajout-programme' }}" class="p-8 space-y-6">
                @csrf

                @if (isset($programme))
                    <input type="hidden" name="programme_id" value="{{ $programme->id }}">
                @endif

                {{-- Titre --}}
                <div>
                    <label for="titre" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">
                        NOM DU PROGRAMME <span class="text-coral">*</span>
                    </label>
                    <input
                        id="titre"
                        type="text"
                        name="titre"
                        value="{{ old('titre', $programme->titre ?? '') }}"
                        placeholder="Ex: Programme préparation compétition"
                        required
                        class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg placeholder-taupe transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)]"
                    />
                </div>

                {{-- Dates --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="debut" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">
                            DATE DE DÉBUT <span class="text-coral">*</span>
                        </label>
                        <input
                            id="debut"
                            type="date"
                            name="date_debut"
                            value="{{ old('date_debut', isset($programme) && $programme->date_debut ? (\Carbon\Carbon::parse($programme->date_debut)->format('Y-m-d')) : '') }}"
                            required
                            class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)]"
                        />
                    </div>
                    <div>
                        <label for="fin" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-2">
                            DATE DE FIN <span class="text-coral">*</span>
                        </label>
                        <input
                            id="fin"
                            type="date"
                            name="date_fin"
                            value="{{ old('date_fin', isset($programme) && $programme->date_fin ? (\Carbon\Carbon::parse($programme->date_fin)->format('Y-m-d')) : '') }}"
                            required
                            class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)]"
                        />
                    </div>
                </div>

                {{-- Section Exercices --}}
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-base font-medium text-navy">Exercices du Programme</h3>
                            <p class="text-[13px] text-taupe mt-1">Sélectionnez les exercices à inclure dans ce programme</p>
                        </div>
                        <button id="ajouter-exercice" type="button"
                                class="inline-flex items-center px-4 py-2 bg-transparent text-navy border border-navy rounded-lg font-medium text-[13px] hover:bg-navy hover:text-white transition-colors duration-150">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Ajouter un exercice
                        </button>
                    </div>

                    <ul id="liste-exercices" class="space-y-3">
                        @if(isset($programme))
                            @foreach($programme->exercices as $exerciceProgramme)
                                <li class="exercice-item flex items-center gap-3 bg-light rounded-lg p-3 border border-taupe/20">
                                    <div class="relative flex-1">
                                        <select name="exercices[]"
                                                class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)] appearance-none">
                                            <option value="">-- Choisir un exercice --</option>
                                            @foreach($exercices as $exercice)
                                                <option value="{{ $exercice->id }}" {{ $exercice->id == $exerciceProgramme->id ? 'selected' : '' }}>
                                                    {{ $exercice->nom_exercice }}
                                                    @if($exercice->duree) ({{ $exercice->duree }} min) @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                            <svg class="w-4 h-4 text-taupe" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <button type="button" class="btn-supprimer flex-shrink-0 p-2 text-taupe hover:text-coral transition-colors duration-150">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </li>
                            @endforeach
                        @endif
                    </ul>

                    <div id="liste-vide" class="{{ (isset($programme) && $programme->exercices->isNotEmpty()) ? 'hidden' : '' }} text-center py-8 bg-light rounded-xl border border-dashed border-taupe/30 mt-3">
                        <p class="text-taupe text-[13px] italic">Aucun exercice ajouté — cliquez sur "Ajouter un exercice"</p>
                    </div>
                </div>

                {{-- Boutons --}}
                <div class="flex gap-4 pt-2 border-t border-taupe/20">
                    <a href="{{ route('dashboard') }}"
                       class="flex-1 text-center px-5 py-[10px] bg-transparent text-navy border border-navy font-medium text-sm rounded-lg hover:bg-navy hover:text-white transition-colors duration-150">
                        Annuler
                    </a>
                    <button type="submit"
                            class="flex-1 px-5 py-[10px] bg-navy text-white font-medium text-sm rounded-lg hover:bg-opacity-90 transition-colors duration-150" style="box-shadow: var(--shadow-sm)">
                        {{ isset($programme) ? 'Enregistrer les modifications' : 'Créer le programme' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Template pour les nouveaux exercices -->
    <template id="exercice-template">
        <li class="exercice-item flex items-center gap-3 bg-light rounded-lg p-3 border border-taupe/20">
            <div class="relative flex-1">
                <select name="exercices[]"
                        class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)] appearance-none">
                    <option value="">-- Choisir un exercice --</option>
                    @foreach($exercices as $exercice)
                        <option value="{{ $exercice->id }}">
                            {{ $exercice->nom_exercice }}
                            @if($exercice->duree) ({{ $exercice->duree }} min) @endif
                        </option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                    <svg class="w-4 h-4 text-taupe" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>
            <button type="button" class="btn-supprimer flex-shrink-0 p-2 text-taupe hover:text-coral transition-colors duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </li>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ul = document.getElementById('liste-exercices');
            const btnAjouter = document.getElementById('ajouter-exercice');
            const template = document.getElementById('exercice-template');
            const listeVide = document.getElementById('liste-vide');

            function updateListeVide() {
                if (ul.querySelectorAll('.exercice-item').length === 0) {
                    listeVide.classList.remove('hidden');
                } else {
                    listeVide.classList.add('hidden');
                }
            }

            btnAjouter.addEventListener('click', function () {
                const clone = document.importNode(template.content, true);
                ul.appendChild(clone);
                updateListeVide();
                const lastSelect = ul.querySelector('li.exercice-item:last-of-type select');
                if (lastSelect) lastSelect.focus();
            });

            ul.addEventListener('click', function (event) {
                if (event.target && event.target.closest('.btn-supprimer')) {
                    const li = event.target.closest('li.exercice-item');
                    if (li) {
                        li.style.opacity = '0';
                        li.style.transform = 'translateX(-8px)';
                        li.style.transition = 'opacity 150ms ease, transform 150ms ease';
                        setTimeout(() => { li.remove(); updateListeVide(); }, 150);
                    }
                }
            });

            const dateDebut = document.getElementById('debut');
            const dateFin = document.getElementById('fin');

            dateDebut.addEventListener('change', function() {
                dateFin.min = this.value;
            });

            dateFin.addEventListener('change', function() {
                if (dateDebut.value && this.value < dateDebut.value) {
                    alert('La date de fin doit être postérieure à la date de début');
                    this.value = '';
                }
            });
        });
    </script>

</x-app-layout>
