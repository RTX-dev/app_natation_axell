<x-app-layout>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- HERO / HEADER avec vagues --}}
    <div class="relative bg-gradient-to-br from-deepblue to-deepblueLight pt-24 pb-20 mb-16 overflow-hidden">
        {{-- Effet de vagues animées --}}
        <div class="absolute bottom-0 left-0 right-0">
            <svg class="waves" xmlns="http://www.w3.org/2000/svg" viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
                <defs>
                    <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
                </defs>
                <g class="parallax">
                    <use href="#gentle-wave" x="48" y="0" fill="rgba(255,255,255,0.7)" />
                    <use href="#gentle-wave" x="48" y="3" fill="rgba(255,255,255,0.5)" />
                    <use href="#gentle-wave" x="48" y="5" fill="rgba(255,255,255,0.3)" />
                    <use href="#gentle-wave" x="48" y="7" fill="#f9fafb" />
                </g>
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 text-center relative z-10">
            <div class="inline-block p-2 bg-white/10 backdrop-blur-sm rounded-2xl mb-6">
                <svg class="w-16 h-16 text-white mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>

            <h1 class="text-5xl sm:text-6xl font-extrabold text-white mb-4 tracking-tight">
                Dashboard Administrateur
            </h1>
            <p class="text-blue-100 text-xl max-w-2xl mx-auto font-light">
                Gérez vos coachs et sportifs depuis une interface claire et performante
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
        </style>
    </div>

    {{-- STATS CARDS --}}
    <div class="max-w-7xl mx-auto px-4 -mt-32 mb-12 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Total Coachs --}}
            <div class="bg-white rounded-2xl shadow-xl p-6 border-l-4 border-deepblue transform hover:scale-105 transition duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-1">Total Coachs</p>
                        <p class="text-4xl font-bold text-deepblue">{{ $coachs->count() }}</p>
                    </div>
                    <div class="bg-deepblueLight/20 rounded-full p-4">
                        <svg class="w-8 h-8 text-deepblue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Total Sportifs --}}
            <div class="bg-white rounded-2xl shadow-xl p-6 border-l-4 border-deepcoral transform hover:scale-105 transition duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-1">Total Sportifs</p>
                        <p class="text-4xl font-bold text-deepcoral">{{ $sportifs->count() }}</p>
                    </div>
                    <div class="bg-deepcoral/20 rounded-full p-4">
                        <svg class="w-8 h-8 text-deepcoral" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Sportifs sans coach --}}
            <div class="bg-white rounded-2xl shadow-xl p-6 border-l-4 border-deepbeige transform hover:scale-105 transition duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-1">Sans Coach</p>
                        <p class="text-4xl font-bold text-deepbeige">{{ $sportifs->where('coatch_id', null)->count() }}</p>
                    </div>
                    <div class="bg-deepbeige/50 rounded-full p-4">
                        <svg class="w-8 h-8 text-deepbeige" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CONTENU PRINCIPAL --}}
    <div class="bg-gray-50 min-h-screen pb-20">
        <div class="max-w-7xl mx-auto px-4">

            {{-- Messages --}}
            @if(session('success'))
                <div class="mb-8 bg-gradient-to-r from-green-50 to-green-100 border-l-4 border-green-500 text-green-800 px-6 py-4 rounded-xl shadow-lg animate-fade-in">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-8 bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 text-red-800 px-6 py-4 rounded-xl shadow-lg animate-fade-in">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <span class="font-medium">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                {{-- ================= COACHS ================= --}}
                <div class="bg-white rounded-3xl shadow-2xl overflow-hidden transform hover:shadow-3xl transition duration-300">
                    {{-- Header --}}
                    <div class="bg-gradient-to-r from-deepblue to-deepblueLight px-8 py-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <h3 class="text-2xl font-bold text-white">
                                    Coachs
                                </h3>
                            </div>
                            <span class="bg-white/20 backdrop-blur-sm text-white text-sm font-bold px-4 py-2 rounded-full">
                                {{ $coachs->count() }}
                            </span>
                        </div>
                    </div>

                    {{-- Liste --}}
                    <div class="p-8 space-y-4 max-h-[600px] overflow-y-auto">
                        @forelse($coachs as $coach)
                            <div class="group bg-gradient-to-br from-gray-50 to-blue-50 rounded-2xl p-5 border border-gray-200 hover:border-deepblueLight transition duration-300 hover:shadow-lg">
                                <div class="flex items-start space-x-4 mb-3">
                                    <div class="relative">
                                        <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-deepblue to-deepblueLight flex items-center justify-center text-white font-bold text-xl shadow-lg group-hover:scale-110 transition duration-300">
                                            {{ strtoupper(substr($coach->name, 0, 1)) }}
                                        </div>
                                        <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-500 rounded-full border-2 border-white"></div>
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <p class="font-bold text-gray-900 text-lg truncate">
                                            {{ $coach->name }} {{ $coach->prenom }}
                                        </p>
                                        <p class="text-sm text-gray-600 truncate flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                            {{ $coach->email }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Sportifs assignés --}}
                                @if($coach->sportifs->isNotEmpty())
                                    <div class="mt-4 pl-4 border-l-3 border-deepblueLight bg-white/50 rounded-r-xl p-3">
                                        <p class="text-xs font-bold text-deepblue mb-2 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                            </svg>
                                            Sportifs ({{ $coach->sportifs->count() }})
                                        </p>
                                        <div class="space-y-2">
                                            @foreach($coach->sportifs->take(3) as $sportif)
                                                <div class="flex items-center text-sm text-gray-700">
                                                    <span class="w-2 h-2 bg-deepcoral rounded-full mr-2 flex-shrink-0"></span>
                                                    <span class="truncate">{{ $sportif->name }} {{ $sportif->prenom }}</span>
                                                </div>
                                            @endforeach
                                            @if($coach->sportifs->count() > 3)
                                                <p class="text-xs text-deepblue font-semibold pl-4">
                                                    +{{ $coach->sportifs->count() - 3 }} de plus
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <div class="mt-3 text-center py-3 bg-gray-100 rounded-xl">
                                        <p class="text-xs text-gray-500 italic">
                                            Aucun sportif assigné
                                        </p>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-16">
                                <svg class="w-20 h-20 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                                <p class="text-gray-500 font-medium">Aucun coach trouvé</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- ================= SPORTIFS ================= --}}
                <div class="bg-white rounded-3xl shadow-2xl overflow-hidden transform hover:shadow-3xl transition duration-300">
                    {{-- Header --}}
                    <div class="bg-gradient-to-r from-deepcoral to-red-300 px-8 py-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                <h3 class="text-2xl font-bold text-white">
                                    Sportifs
                                </h3>
                            </div>
                            <span class="bg-white/20 backdrop-blur-sm text-white text-sm font-bold px-4 py-2 rounded-full">
                                {{ $sportifs->count() }}
                            </span>
                        </div>
                    </div>

                    {{-- Liste --}}
                    <div class="p-8 space-y-4 max-h-[600px] overflow-y-auto">
                        @forelse($sportifs as $sportif)
                            <div class="group bg-gradient-to-br from-gray-50 to-red-50 rounded-2xl p-5 border border-gray-200 hover:border-deepcoral transition duration-300 hover:shadow-lg">
                                <div class="flex flex-col gap-4">
                                    {{-- Info sportif --}}
                                    <div class="flex items-start space-x-4">
                                        <div class="relative">
                                            <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-deepcoral to-red-300 flex items-center justify-center text-white font-bold text-xl shadow-lg group-hover:scale-110 transition duration-300">
                                                {{ strtoupper(substr($sportif->name, 0, 1)) }}
                                            </div>
                                            @if($sportif->coach)
                                                <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-deepblue rounded-full border-2 border-white"></div>
                                            @endif
                                        </div>

                                        <div class="flex-1 min-w-0">
                                            <p class="font-bold text-gray-900 text-lg truncate">
                                                {{ $sportif->name }} {{ $sportif->prenom }}
                                            </p>
                                            <p class="text-sm text-gray-600 truncate flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                </svg>
                                                {{ $sportif->email }}
                                            </p>

                                            @if($sportif->coach)
                                                <div class="mt-2 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-deepblue">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                                    </svg>
                                                    {{ $sportif->coach->name }} {{ $sportif->coach->prenom }}
                                                </div>
                                            @else
                                                <div class="mt-2 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-700">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                    </svg>
                                                    Sans coach
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Actions --}}
                                    <div class="flex gap-2 flex-wrap">
                                        <a href="{{ route('sportif.assigner-coach', $sportif->id) }}"
                                           class="flex-1 min-w-[140px] px-4 py-2.5 bg-gradient-to-r from-deepblue to-deepblueLight text-white text-xs font-semibold rounded-xl shadow-md hover:shadow-xl hover:scale-105 transition duration-300 text-center">
                                            {{ $sportif->coach ? '🔄 Changer coach' : '➕ Assigner coach' }}
                                        </a>

                                        <a href="{{ route('sportif.assigner-programmes', $sportif->id) }}"
                                           class="flex-1 min-w-[140px] px-4 py-2.5 bg-gradient-to-r from-deepcoral to-red-300 text-white text-xs font-semibold rounded-xl shadow-md hover:shadow-xl hover:scale-105 transition duration-300 text-center">
                                            📋 Programmes
                                        </a>

                                        <form method="POST"
                                              action="{{ route('sportif.supprimer', $sportif->id) }}"
                                              onsubmit="return confirm('⚠️ Supprimer {{ $sportif->name }} {{ $sportif->prenom }} ?');"
                                              class="flex-1 min-w-[140px]">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="w-full px-4 py-2.5 bg-gradient-to-r from-red-600 to-red-700 text-white text-xs font-semibold rounded-xl shadow-md hover:shadow-xl hover:scale-105 transition duration-300">
                                                🗑️ Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-16">
                                <svg class="w-20 h-20 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <p class="text-gray-500 font-medium">Aucun sportif trouvé</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
