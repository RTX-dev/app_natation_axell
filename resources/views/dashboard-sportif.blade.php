<x-app-layout>
    <x-slot name="header">
        <h2 class="font-medium text-base text-navy leading-tight">
            {{ __('Mon Dashboard Sportif') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-light min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Messages --}}
            @if(session('success'))
                <div class="mb-6 bg-white border-l-4 border-navy text-navy px-4 py-3 rounded-xl" style="box-shadow: var(--shadow-sm)">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-white border-l-4 border-coral text-navy px-4 py-3 rounded-xl" style="box-shadow: var(--shadow-sm)">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Section : Informations du sportif --}}
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white rounded-xl border border-taupe/30 overflow-hidden" style="box-shadow: var(--shadow-sm)">
                        <div class="p-6">
                            <h3 class="text-base font-medium text-navy mb-6 pb-2 border-b border-taupe/20">{{ __("Mes Informations") }}</h3>

                            <div class="flex flex-col items-center mb-8">
                                <div class="h-24 w-24 rounded-xl bg-navy flex items-center justify-center text-white font-medium text-3xl mb-4">
                                    {{ strtoupper(substr($sportif->name, 0, 1)) }}
                                </div>
                                <h4 class="text-xl font-medium text-navy">
                                    {{ $sportif->name }} {{ $sportif->prenom }}
                                </h4>
                                <p class="text-[13px] text-taupe mt-1">{{ $sportif->email }}</p>
                                @if($sportif->numero_de_telephone)
                                    <p class="text-[13px] text-taupe mt-2">{{ $sportif->numero_de_telephone }}</p>
                                @endif
                            </div>

                            {{-- Coach assigné --}}
                            <div class="pt-2">
                                <h4 class="text-[11px] font-medium text-taupe tracking-[0.08em] mb-4">MON COACH</h4>
                                @if($sportif->coach)
                                    <div class="bg-light rounded-xl p-4 border border-taupe/20">
                                        <div class="flex items-center space-x-4">
                                            <div class="h-10 w-10 rounded-lg bg-navy flex items-center justify-center text-white font-medium text-sm flex-shrink-0">
                                                {{ strtoupper(substr($sportif->coach->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-medium text-navy text-[13px]">
                                                    {{ $sportif->coach->name }} {{ $sportif->coach->prenom }}
                                                </p>
                                                <p class="text-[11px] text-taupe">{{ $sportif->coach->email }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-light rounded-xl p-6 text-center border border-dashed border-taupe/40">
                                        <p class="text-taupe text-[13px] italic">Aucun coach assigné pour le moment</p>
                                    </div>
                                @endif
                            </div>

                            {{-- Statistiques --}}
                            <div class="pt-6 mt-6 border-t border-taupe/20">
                                <h4 class="text-[11px] font-medium text-taupe tracking-[0.08em] mb-4">STATISTIQUES</h4>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="bg-light rounded-xl p-4 text-center border border-taupe/20">
                                        <p class="text-3xl font-medium text-navy">
                                            {{ $sportif->programmes->count() }}
                                        </p>
                                        <p class="text-[11px] font-medium text-taupe mt-1 tracking-[0.08em]">PROGRAMMES</p>
                                    </div>
                                    <div class="bg-coral/10 rounded-xl p-4 text-center border border-coral/20">
                                        <p class="text-3xl font-medium text-coral">
                                            {{ $sportif->programmes->sum(function($p) { return $p->exercices->count(); }) }}
                                        </p>
                                        <p class="text-[11px] font-medium text-taupe mt-1 tracking-[0.08em]">EXERCICES</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section : Programmes --}}
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl border border-taupe/30 overflow-hidden min-h-full" style="box-shadow: var(--shadow-sm)">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-6 pb-2 border-b border-taupe/20">
                                <h3 class="text-base font-medium text-navy">{{ __("Mes Programmes") }}</h3>
                                <span class="badge">{{ $sportif->programmes->count() }}</span>
                            </div>

                            @forelse($sportif->programmes as $programme)
                                <div class="mb-8 bg-white rounded-xl border border-taupe/20 overflow-hidden hover:border-taupe/50 transition-colors duration-150">

                                    {{-- En-tête du programme --}}
                                    <div class="bg-light p-5 border-b border-taupe/20">
                                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                            <div class="flex-1">
                                                <div class="flex items-center gap-3 mb-2">
                                                    <h4 class="text-base font-medium text-navy">
                                                        {{ $programme->titre }}
                                                    </h4>
                                                    @php
                                                        $now = \Carbon\Carbon::now();
                                                        $debut = \Carbon\Carbon::parse($programme->date_debut);
                                                        $fin = \Carbon\Carbon::parse($programme->date_fin);
                                                    @endphp
                                                    @if($now->lt($debut))
                                                        <span class="badge-outline text-[11px]">À venir</span>
                                                    @elseif($now->between($debut, $fin))
                                                        <span class="badge-accent text-[11px]">En cours</span>
                                                    @else
                                                        <span class="badge-muted text-[11px]">Terminé</span>
                                                    @endif
                                                </div>

                                                <div class="flex flex-wrap gap-4 text-[13px] text-taupe">
                                                    <span>Du {{ \Carbon\Carbon::parse($programme->date_debut)->format('d/m/Y') }}</span>
                                                    <span>au {{ \Carbon\Carbon::parse($programme->date_fin)->format('d/m/Y') }}</span>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-2 bg-white px-3 py-1.5 rounded-lg border border-taupe/20">
                                                <span class="text-[11px] font-medium text-taupe tracking-[0.08em]">EXERCICES</span>
                                                <span class="badge">{{ $programme->exercices->count() }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Liste des exercices --}}
                                    <div class="p-5">
                                        @if($programme->exercices->isNotEmpty())
                                            <div class="space-y-3">
                                                @foreach($programme->exercices as $exercice)
                                                    <div class="bg-light rounded-lg border border-taupe/20 p-4 hover:border-taupe/40 transition-colors duration-150">
                                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                                            <div class="flex-1">
                                                                <div class="flex items-center mb-1">
                                                                    <span class="inline-block w-1.5 h-1.5 bg-coral rounded-full mr-2.5"></span>
                                                                    <h6 class="font-medium text-navy text-[13px]">{{ $exercice->nom_exercice }}</h6>
                                                                </div>
                                                                <p class="text-[13px] text-taupe ml-4 line-clamp-2">{{ $exercice->description }}</p>
                                                            </div>
                                                            @if($exercice->pivot->duree)
                                                                <div class="ml-4 flex-shrink-0">
                                                                    <span class="badge-muted">{{ $exercice->pivot->duree }} min</span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-center py-6 bg-light rounded-lg border border-dashed border-taupe/30">
                                                <p class="text-[13px] text-taupe italic">Aucun exercice dans ce programme</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-16 bg-light rounded-xl border border-dashed border-taupe/30">
                                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-xl bg-white border border-taupe/20 mb-4">
                                        <svg class="w-8 h-8 text-taupe" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                        </svg>
                                    </div>
                                    <h4 class="text-base font-medium text-navy mb-2">Aucun programme assigné</h4>
                                    <p class="text-taupe text-[13px] max-w-md mx-auto">
                                        Votre coach ne vous a pas encore assigné de programme d'entraînement. Revenez plus tard !
                                    </p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
