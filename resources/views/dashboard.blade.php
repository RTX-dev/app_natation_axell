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

        <div class="max-w-7xl mx-auto px-4 text-center relative z-10">
            <div class="inline-block p-2 bg-white/10 rounded-xl mb-6">
                <svg class="w-16 h-16 text-white mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <h1 class="font-display text-4xl sm:text-5xl text-white mb-4">
                Dashboard Administrateur
            </h1>
            <p class="text-taupe text-lg max-w-2xl mx-auto">
                Gérez vos coachs et sportifs depuis une interface claire et performante
            </p>
        </div>
    </div>

    {{-- STATS CARDS --}}
    <div class="max-w-7xl mx-auto px-4 -mt-32 mb-12 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Total Coachs --}}
            <div class="bg-white rounded-xl border-l-4 border-navy p-6" style="box-shadow: var(--shadow-sm)">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-taupe text-[13px] font-medium mb-1">Total Coachs</p>
                        <p class="text-4xl font-medium text-navy">{{ $coachs->count() }}</p>
                    </div>
                    <div class="bg-navy/10 rounded-lg p-3">
                        <svg class="w-7 h-7 text-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Total Sportifs --}}
            <div class="bg-white rounded-xl border-l-4 border-coral p-6" style="box-shadow: var(--shadow-sm)">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-taupe text-[13px] font-medium mb-1">Total Sportifs</p>
                        <p class="text-4xl font-medium text-coral">{{ $sportifs->count() }}</p>
                    </div>
                    <div class="bg-coral/10 rounded-lg p-3">
                        <svg class="w-7 h-7 text-coral" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Sportifs sans coach --}}
            <div class="bg-white rounded-xl border-l-4 border-taupe p-6" style="box-shadow: var(--shadow-sm)">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-taupe text-[13px] font-medium mb-1">Sans Coach</p>
                        <p class="text-4xl font-medium text-taupe">{{ $sportifs->where('coatch_id', null)->count() }}</p>
                    </div>
                    <div class="bg-taupe/20 rounded-lg p-3">
                        <svg class="w-7 h-7 text-taupe" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CONTENU PRINCIPAL --}}
    <div class="bg-light min-h-screen pb-20">
        <div class="max-w-7xl mx-auto px-4">

            {{-- Messages --}}
            @if(session('success'))
                <div class="mb-8 bg-white border-l-4 border-navy text-navy px-6 py-4 rounded-xl" style="box-shadow: var(--shadow-sm)">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3 text-navy" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-8 bg-white border-l-4 border-coral text-navy px-6 py-4 rounded-xl" style="box-shadow: var(--shadow-sm)">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3 text-coral" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <span class="font-medium">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                {{-- ================= COACHS ================= --}}
                <div class="bg-white rounded-xl border border-taupe/30 overflow-hidden" style="box-shadow: var(--shadow-sm)">
                    <div class="card-header flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <h3 class="text-base font-medium text-white">Coachs</h3>
                        </div>
                        <span class="badge bg-white/20 text-white border-0">{{ $coachs->count() }}</span>
                    </div>

                    <div class="p-6 space-y-3 max-h-[600px] overflow-y-auto">
                        @forelse($coachs as $coach)
                            <div class="bg-light rounded-xl p-4 border border-taupe/20 hover:border-taupe/50 transition-colors duration-150">
                                <div class="flex items-start space-x-4 mb-3">
                                    <div class="h-12 w-12 rounded-lg bg-navy flex items-center justify-center text-white font-medium text-lg flex-shrink-0">
                                        {{ strtoupper(substr($coach->name, 0, 1)) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-navy truncate">
                                            {{ $coach->name }} {{ $coach->prenom }}
                                        </p>
                                        <p class="text-[13px] text-taupe truncate">{{ $coach->email }}</p>
                                    </div>
                                </div>

                                @if($coach->sportifs->isNotEmpty())
                                    <div class="mt-3 pl-4 border-l-2 border-taupe/30 bg-white rounded-r-lg p-3">
                                        <p class="text-[11px] font-medium text-navy tracking-[0.08em] mb-2">
                                            SPORTIFS ({{ $coach->sportifs->count() }})
                                        </p>
                                        <div class="space-y-1">
                                            @foreach($coach->sportifs->take(3) as $sportif)
                                                <div class="flex items-center text-[13px] text-navy">
                                                    <span class="w-1.5 h-1.5 bg-coral rounded-full mr-2 flex-shrink-0"></span>
                                                    <span class="truncate">{{ $sportif->name }} {{ $sportif->prenom }}</span>
                                                </div>
                                            @endforeach
                                            @if($coach->sportifs->count() > 3)
                                                <p class="text-[11px] text-taupe pl-3">
                                                    +{{ $coach->sportifs->count() - 3 }} de plus
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <div class="mt-3 text-center py-2 bg-white rounded-lg border border-taupe/20">
                                        <p class="text-[13px] text-taupe italic">Aucun sportif assigné</p>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-16">
                                <svg class="w-16 h-16 mx-auto text-taupe/30 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                                <p class="text-taupe font-medium">Aucun coach trouvé</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- ================= SPORTIFS ================= --}}
                <div class="bg-white rounded-xl border border-taupe/30 overflow-hidden" style="box-shadow: var(--shadow-sm)">
                    <div class="bg-coral px-6 py-[14px] rounded-t-xl flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <h3 class="text-base font-medium text-white">Sportifs</h3>
                        </div>
                        <span class="badge bg-white/20 text-white border-0">{{ $sportifs->count() }}</span>
                    </div>

                    <div class="p-6 space-y-3 max-h-[600px] overflow-y-auto">
                        @forelse($sportifs as $sportif)
                            <div class="bg-light rounded-xl p-4 border border-taupe/20 hover:border-taupe/50 transition-colors duration-150">
                                <div class="flex flex-col gap-4">
                                    <div class="flex items-start space-x-4">
                                        <div class="h-12 w-12 rounded-lg bg-coral flex items-center justify-center text-white font-medium text-lg flex-shrink-0">
                                            {{ strtoupper(substr($sportif->name, 0, 1)) }}
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="font-medium text-navy truncate">
                                                {{ $sportif->name }} {{ $sportif->prenom }}
                                            </p>
                                            <p class="text-[13px] text-taupe truncate">{{ $sportif->email }}</p>

                                            @if($sportif->coach)
                                                <div class="mt-2 inline-flex items-center px-[10px] py-[3px] rounded-full text-[11px] font-medium bg-navy/10 text-navy tracking-[0.08em]">
                                                    {{ $sportif->coach->name }} {{ $sportif->coach->prenom }}
                                                </div>
                                            @else
                                                <div class="mt-2 inline-flex items-center px-[10px] py-[3px] rounded-full text-[11px] font-medium bg-coral/10 text-coral tracking-[0.08em]">
                                                    Sans coach
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex gap-2 flex-wrap">
                                        <a href="{{ route('sportif.assigner-coach', $sportif->id) }}"
                                           class="flex-1 min-w-[130px] px-4 py-2 bg-navy text-white text-[13px] font-medium rounded-lg hover:bg-opacity-90 transition-colors duration-150 text-center">
                                            {{ $sportif->coach ? 'Changer coach' : 'Assigner coach' }}
                                        </a>

                                        <a href="{{ route('sportif.assigner-programmes', $sportif->id) }}"
                                           class="flex-1 min-w-[130px] px-4 py-2 bg-coral text-white text-[13px] font-medium rounded-lg hover:bg-opacity-90 transition-colors duration-150 text-center">
                                            Programmes
                                        </a>

                                        <form method="POST"
                                              action="{{ route('sportif.supprimer', $sportif->id) }}"
                                              onsubmit="return confirm('Supprimer {{ $sportif->name }} {{ $sportif->prenom }} ?');"
                                              class="flex-1 min-w-[130px]">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="w-full px-4 py-2 bg-transparent text-coral border border-coral text-[13px] font-medium rounded-lg hover:bg-coral hover:text-white transition-colors duration-150">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-16">
                                <svg class="w-16 h-16 mx-auto text-taupe/30 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <p class="text-taupe font-medium">Aucun sportif trouvé</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
