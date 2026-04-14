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

        <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
            <div class="inline-block p-2 bg-white/10 rounded-xl mb-6">
                <svg class="w-16 h-16 text-white mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <h1 class="font-display text-4xl sm:text-5xl text-white mb-4">Assigner un Coach</h1>
            <p class="text-taupe text-lg max-w-2xl mx-auto">Connectez votre sportif avec le coach idéal pour un suivi personnalisé</p>
        </div>
    </div>

    {{-- CONTENU --}}
    <div class="bg-light min-h-screen pb-20 -mt-32">
        <div class="max-w-4xl mx-auto px-4 relative z-20">

            <div class="bg-white rounded-xl border border-taupe/30 overflow-hidden" style="box-shadow: var(--shadow-md)">

                {{-- INFO SPORTIF --}}
                <div class="bg-light p-8 border-b border-taupe/20">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-medium text-navy flex items-center">
                            <svg class="w-5 h-5 mr-2 text-taupe" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Informations du sportif
                        </h3>
                        <span class="badge">Actif</span>
                    </div>

                    <div class="flex items-center space-x-5 bg-white rounded-xl p-6" style="box-shadow: var(--shadow-sm)">
                        <div class="h-16 w-16 rounded-xl bg-navy flex items-center justify-center text-white font-medium text-2xl flex-shrink-0">
                            {{ strtoupper(substr($sportif->name, 0, 1)) }}
                        </div>

                        <div class="flex-1">
                            <p class="text-xl font-medium text-navy mb-1">{{ $sportif->name }} {{ $sportif->prenom }}</p>
                            <p class="text-taupe text-[13px] mb-3">{{ $sportif->email }}</p>

                            @if($sportif->coach)
                                <div class="inline-flex items-center px-[10px] py-[3px] bg-navy/10 text-navy rounded-full text-[11px] font-medium tracking-[0.08em]">
                                    Coach actuel : {{ $sportif->coach->name }} {{ $sportif->coach->prenom }}
                                </div>
                            @else
                                <div class="inline-flex items-center px-[10px] py-[3px] bg-coral/10 text-coral rounded-full text-[11px] font-medium tracking-[0.08em]">
                                    Aucun coach assigné
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- FORMULAIRE --}}
                <div class="p-8">
                    <form method="POST" action="{{ route('sportif.assigner-coach.store', $sportif->id) }}" class="space-y-8">
                        @csrf

                        <div>
                            <label for="coach_id" class="block text-[11px] font-medium text-taupe tracking-[0.08em] mb-4">
                                SÉLECTIONNER UN COACH
                            </label>

                            <div class="relative">
                                <select id="coach_id" name="coach_id" required
                                        class="w-full px-[14px] py-[10px] text-[15px] text-navy bg-white border border-taupe rounded-lg transition-all duration-150 focus:outline-none focus:border-navy focus:shadow-[0_0_0_3px_rgba(16,37,66,0.08)] appearance-none cursor-pointer">
                                    <option value="">-- Choisir un coach --</option>
                                    @foreach($coachs as $coach)
                                        <option value="{{ $coach->id }}" {{ $sportif->coach_id == $coach->id ? 'selected' : '' }}>
                                            {{ $coach->name }} {{ $coach->prenom }} ({{ $coach->sportifs->count() }} sportif{{ $coach->sportifs->count() > 1 ? 's' : '' }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                    <svg class="w-5 h-5 text-taupe" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>

                            @error('coach_id')
                                <p class="mt-2 text-[13px] text-coral">{{ $message }}</p>
                            @enderror

                            <p class="mt-3 text-[13px] text-taupe">Le nombre entre parenthèses indique le nombre de sportifs déjà assignés au coach</p>
                        </div>

                        {{-- Liste coachs --}}
                        <div class="bg-light rounded-xl p-6 border border-taupe/30">
                            <h4 class="font-medium text-navy mb-4 text-[13px]">Coachs disponibles ({{ $coachs->count() }})</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($coachs->take(6) as $coach)
                                    <div class="bg-white rounded-lg p-4 border border-taupe/20 hover:border-taupe/50 transition-colors duration-150 flex items-center space-x-3">
                                        <div class="h-9 w-9 rounded-lg bg-navy flex items-center justify-center text-white font-medium text-sm flex-shrink-0">
                                            {{ strtoupper(substr($coach->name, 0, 1)) }}
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="font-medium text-navy text-[13px] truncate">{{ $coach->name }} {{ $coach->prenom }}</p>
                                            <p class="text-[11px] text-taupe">{{ $coach->sportifs->count() }} sportif{{ $coach->sportifs->count() > 1 ? 's' : '' }}</p>
                                        </div>
                                    </div>
                                @endforeach
                                @if($coachs->count() > 6)
                                    <div class="col-span-full text-center text-[13px] text-taupe italic">
                                        +{{ $coachs->count() - 6 }} autre(s) coach(s)
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- BOUTONS --}}
                        <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-taupe/20">
                            <a href="{{ route('dashboard') }}"
                               class="w-full sm:w-auto px-6 py-[10px] bg-transparent text-navy border border-navy rounded-lg font-medium text-sm hover:bg-navy hover:text-white transition-colors duration-150 flex items-center justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                Annuler
                            </a>
                            <button type="submit"
                                    class="w-full sm:w-auto px-6 py-[10px] bg-navy text-white rounded-lg font-medium text-sm hover:bg-opacity-90 transition-colors duration-150 flex items-center justify-center" style="box-shadow: var(--shadow-sm)">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                {{ $sportif->coach ? 'Changer le coach' : 'Assigner le coach' }}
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
                            L'assignation d'un coach permettra un suivi personnalisé du sportif. Le coach pourra créer des programmes d'entraînement adaptés et suivre les performances.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
