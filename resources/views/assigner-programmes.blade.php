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

        <div class="max-w-5xl mx-auto px-4 text-center relative z-10">
            <div class="inline-block p-2 bg-white/10 rounded-xl mb-6">
                <svg class="w-16 h-16 text-white mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
            </div>
            <h1 class="font-display text-4xl sm:text-5xl text-white mb-4">
                Assigner des Programmes
            </h1>
            <p class="text-taupe text-lg max-w-2xl mx-auto">
                Créez un plan d'entraînement personnalisé pour votre sportif
            </p>
        </div>
    </div>

    {{-- CONTENU PRINCIPAL --}}
    <div class="bg-light min-h-screen pb-20 -mt-32">
        <div class="max-w-5xl mx-auto px-4 relative z-20">

            {{-- CARTE INFO SPORTIF --}}
            <div class="bg-white rounded-xl border border-taupe/30 overflow-hidden mb-8" style="box-shadow: var(--shadow-sm)">
                <div class="bg-light p-8 border-b border-taupe/20">
                    <div class="flex items-center space-x-6">
                        <div class="h-20 w-20 rounded-xl bg-navy flex items-center justify-center text-white font-medium text-3xl flex-shrink-0">
                            {{ strtoupper(substr($sportif->name, 0, 1)) }}
                        </div>

                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-2">
                                <h3 class="text-xl font-medium text-navy">
                                    {{ $sportif->name }} {{ $sportif->prenom }}
                                </h3>
                                <span class="badge">Sportif</span>
                            </div>
                            <p class="text-taupe text-[13px] mb-3">{{ $sportif->email }}</p>
                            <div class="inline-flex items-center px-3 py-1.5 bg-white rounded-lg border border-taupe/30" style="box-shadow: var(--shadow-sm)">
                                <span class="text-[13px] font-medium text-navy">
                                    {{ count($programmesAssignes) }} programme(s) actuellement assigné(s)
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- FORMULAIRE --}}
            <div class="bg-white rounded-xl border border-taupe/30 overflow-hidden" style="box-shadow: var(--shadow-sm)">
                <div class="card-header flex items-center justify-between">
                    <h3 class="text-base font-medium text-white flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        Sélectionner les programmes
                    </h3>
                    <p class="text-taupe/80 text-[13px]">Cochez les programmes à assigner</p>
                </div>

                <div class="p-8">
                    <form method="POST" action="{{ route('sportif.assigner-programmes.store', $sportif->id) }}">
                        @csrf

                        {{-- Erreurs --}}
                        @if($errors->any())
                            <div class="mb-8 bg-white border-l-4 border-coral rounded-xl p-6" style="box-shadow: var(--shadow-sm)">
                                <h4 class="font-medium text-navy mb-2">Erreurs détectées</h4>
                                <ul class="list-disc list-inside space-y-1 text-coral text-[13px]">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Liste des programmes --}}
                        @if($programmes->isEmpty())
                            <div class="text-center py-16 bg-light rounded-xl border-2 border-dashed border-taupe/30">
                                <svg class="w-20 h-20 mx-auto text-taupe/30 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p class="text-taupe text-base font-medium mb-4">Aucun programme disponible</p>
                                <a href="/ajout-programme" class="inline-flex items-center px-5 py-[10px] bg-navy text-white font-medium text-sm rounded-lg hover:bg-opacity-90 transition-colors duration-150" style="box-shadow: var(--shadow-sm)">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    Créer un nouveau programme
                                </a>
                            </div>
                        @else
                            <div class="space-y-4 mb-8">
                                @foreach($programmes as $programme)
                                    <div class="bg-light rounded-xl border border-taupe/20 hover:border-taupe/50 transition-colors duration-150 overflow-hidden">
                                        <label class="flex items-start p-6 cursor-pointer">
                                            {{-- Checkbox --}}
                                            <div class="flex-shrink-0 mr-5 mt-1">
                                                <input
                                                    type="checkbox"
                                                    name="programmes[]"
                                                    value="{{ $programme->id }}"
                                                    {{ in_array($programme->id, $programmesAssignes) ? 'checked' : '' }}
                                                    class="h-5 w-5 text-navy border border-taupe rounded focus:ring-navy cursor-pointer transition-colors"
                                                >
                                            </div>

                                            {{-- Contenu --}}
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-start justify-between mb-4">
                                                    <div class="flex-1">
                                                        <h4 class="text-base font-medium text-navy mb-2">
                                                            {{ $programme->titre }}
                                                        </h4>
                                                        <div class="flex flex-wrap gap-3 text-[13px] text-taupe">
                                                            <span class="inline-flex items-center px-3 py-1 bg-white rounded-lg border border-taupe/20">
                                                                Du {{ \Carbon\Carbon::parse($programme->date_debut)->format('d/m/Y') }}
                                                            </span>
                                                            <span class="inline-flex items-center px-3 py-1 bg-white rounded-lg border border-taupe/20">
                                                                au {{ \Carbon\Carbon::parse($programme->date_fin)->format('d/m/Y') }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <span class="badge ml-4 flex-shrink-0">
                                                        {{ $programme->exercices->count() }} exercices
                                                    </span>
                                                </div>

                                                {{-- Liste des exercices --}}
                                                @if($programme->exercices->isNotEmpty())
                                                    <div class="mt-4 pl-4 border-l-2 border-taupe/30 bg-white/60 rounded-r-lg p-4">
                                                        <p class="text-[11px] font-medium text-navy tracking-[0.08em] mb-3">EXERCICES INCLUS</p>
                                                        <div class="flex flex-wrap gap-2">
                                                            @foreach($programme->exercices->take(8) as $exercice)
                                                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-[13px] bg-white text-navy border border-taupe/20">
                                                                    <span class="w-1.5 h-1.5 bg-coral rounded-full mr-2"></span>
                                                                    {{ $exercice->nom_exercice }}
                                                                    @if($exercice->pivot->duree)
                                                                        <span class="ml-2 px-2 py-0.5 bg-light text-taupe rounded text-[11px] font-medium">
                                                                            {{ $exercice->pivot->duree }}min
                                                                        </span>
                                                                    @endif
                                                                </span>
                                                            @endforeach
                                                            @if($programme->exercices->count() > 8)
                                                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-[13px] bg-taupe/20 text-navy font-medium">
                                                                    +{{ $programme->exercices->count() - 8 }} autres
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endif

                                                {{-- Badge si déjà assigné --}}
                                                @if(in_array($programme->id, $programmesAssignes))
                                                    <div class="mt-3 inline-flex items-center">
                                                        <span class="badge-outline text-[11px]">Actuellement assigné</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Info --}}
                            <div class="mb-8 bg-white border-l-4 border-navy rounded-xl p-6" style="box-shadow: var(--shadow-sm)">
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-taupe mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                                    <p class="text-navy text-[13px] leading-relaxed">
                                        Vous pouvez assigner plusieurs programmes à un sportif. Les programmes déjà assignés restent cochés pour faciliter la gestion.
                                    </p>
                                </div>
                            </div>
                        @endif

                        {{-- BOUTONS --}}
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-8 border-t border-taupe/20">
                            <a href="{{ route('dashboard') }}"
                               class="w-full sm:w-auto px-6 py-[10px] bg-transparent text-navy border border-navy rounded-lg font-medium text-sm hover:bg-navy hover:text-white transition-colors duration-150 flex items-center justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                Retour au dashboard
                            </a>

                            <button type="submit"
                                    class="w-full sm:w-auto px-6 py-[10px] bg-coral text-white rounded-lg font-medium text-sm hover:bg-opacity-90 transition-colors duration-150 flex items-center justify-center" style="box-shadow: var(--shadow-sm)">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Valider les programmes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
