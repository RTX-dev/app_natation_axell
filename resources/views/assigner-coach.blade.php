<x-app-layout>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- HERO / HEADER avec vagues --}}
    <div class="relative bg-gradient-to-br from-blue-600 via-blue-700 to-blue-900 pt-24 pb-20 mb-16 overflow-hidden">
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

        <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
            <div class="inline-block p-2 bg-white/10 backdrop-blur-sm rounded-2xl mb-6">
                <svg class="w-16 h-16 text-white mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>

            <h1 class="text-5xl sm:text-6xl font-extrabold text-white mb-4 tracking-tight">
                Assigner un Coach
            </h1>
            <p class="text-blue-100 text-xl max-w-2xl mx-auto font-light">
                Connectez votre sportif avec le coach idéal pour un suivi personnalisé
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

    {{-- CONTENU PRINCIPAL --}}
    <div class="bg-gray-50 min-h-screen pb-20 -mt-32">
        <div class="max-w-4xl mx-auto px-4 relative z-20">

            {{-- CARTE PRINCIPALE --}}
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

                {{-- INFO SPORTIF --}}
                <div class="bg-gradient-to-br from-teal-50 to-blue-50 p-8 border-b-4 border-teal-500">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-2xl font-bold text-gray-900 flex items-center">
                            <svg class="w-7 h-7 mr-3 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Informations du sportif
                        </h3>
                        <span class="bg-teal-500 text-white text-xs font-bold px-4 py-2 rounded-full shadow">
                            Actif
                        </span>
                    </div>

                    <div class="flex items-center space-x-5 bg-white rounded-2xl p-6 shadow-lg">
                        <div class="relative">
                            <div class="h-20 w-20 rounded-2xl bg-gradient-to-br from-teal-500 to-teal-600 flex items-center justify-center text-white font-bold text-3xl shadow-lg">
                                {{ strtoupper(substr($sportif->name, 0, 1)) }}
                            </div>
                            <div class="absolute -bottom-2 -right-2 w-7 h-7 bg-green-500 rounded-full border-4 border-white flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>

                        <div class="flex-1">
                            <p class="text-2xl font-bold text-gray-900 mb-1">
                                {{ $sportif->name }} {{ $sportif->prenom }}
                            </p>
                            <p class="text-gray-600 flex items-center mb-3">
                                <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                {{ $sportif->email }}
                            </p>

                            @if($sportif->coach)
                                <div class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-700 rounded-xl font-semibold text-sm">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                    </svg>
                                    Coach actuel : {{ $sportif->coach->name }} {{ $sportif->coach->prenom }}
                                </div>
                            @else
                                <div class="inline-flex items-center px-4 py-2 bg-orange-100 text-orange-700 rounded-xl font-semibold text-sm">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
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

                        {{-- Sélection du coach --}}
                        <div>
                            <label for="coach_id" class="block text-lg font-bold text-gray-900 mb-4 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                Sélectionner un coach
                            </label>

                            <div class="relative">
                                <select
                                    id="coach_id"
                                    name="coach_id"
                                    required
                                    class="w-full px-5 py-4 text-lg rounded-2xl border-2 border-gray-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition duration-300 appearance-none bg-white shadow-sm hover:border-blue-400 cursor-pointer"
                                >
                                    <option value="">-- Choisir un coach --</option>
                                    @foreach($coachs as $coach)
                                        <option
                                            value="{{ $coach->id }}"
                                            {{ $sportif->coatch_id == $coach->id ? 'selected' : '' }}
                                        >
                                            👨‍🏫 {{ $coach->name }} {{ $coach->prenom }} ({{ $coach->sportifs->count() }} sportif{{ $coach->sportifs->count() > 1 ? 's' : '' }})
                                        </option>
                                    @endforeach
                                </select>

                                {{-- Icône dropdown custom --}}
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>

                            @error('coach_id')
                            <div class="mt-3 flex items-center text-red-600 bg-red-50 px-4 py-3 rounded-xl">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                <span class="font-medium">{{ $message }}</span>
                            </div>
                            @enderror

                            <p class="mt-3 text-sm text-gray-500 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                Le nombre entre parenthèses indique le nombre de sportifs déjà assignés au coach
                            </p>
                        </div>

                        {{-- Liste des coachs disponibles (info visuelle) --}}
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-6 border border-blue-200">
                            <h4 class="font-bold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Coachs disponibles ({{ $coachs->count() }})
                            </h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($coachs->take(6) as $coach)
                                    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 hover:border-blue-300 transition duration-300 flex items-center space-x-3">
                                        <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-blue-600 to-blue-700 flex items-center justify-center text-white font-bold shadow">
                                            {{ strtoupper(substr($coach->name, 0, 1)) }}
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="font-semibold text-gray-900 text-sm truncate">
                                                {{ $coach->name }} {{ $coach->prenom }}
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                {{ $coach->sportifs->count() }} sportif{{ $coach->sportifs->count() > 1 ? 's' : '' }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach

                                @if($coachs->count() > 6)
                                    <div class="col-span-full text-center text-sm text-gray-500 italic">
                                        +{{ $coachs->count() - 6 }} autre{{ $coachs->count() - 6 > 1 ? 's' : '' }} coach{{ $coachs->count() - 6 > 1 ? 's' : '' }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- BOUTONS D'ACTION --}}
                        <div class="flex flex-col sm:flex-row items-center justify-end space-y-3 sm:space-y-0 sm:space-x-4 pt-6 border-t-2 border-gray-100">
                            <a
                                href="{{ route('dashboard') }}"
                                class="w-full sm:w-auto px-8 py-4 bg-gray-100 text-gray-700 rounded-2xl font-semibold text-lg hover:bg-gray-200 transition duration-300 flex items-center justify-center shadow-sm hover:shadow-md"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                Annuler
                            </a>
                            <button
                                type="submit"
                                class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-2xl font-bold text-lg hover:from-blue-700 hover:to-blue-800 transition duration-300 flex items-center justify-center shadow-lg hover:shadow-xl transform hover:scale-105"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                {{ $sportif->coach ? 'Changer le coach' : 'Assigner le coach' }}
                            </button>
                        </div>
                    </form>
                </div>

            </div>

            {{-- INFO SUPPLÉMENTAIRE --}}
            <div class="mt-8 bg-blue-50 border-l-4 border-blue-500 rounded-xl p-6 shadow-sm">
                <div class="flex items-start">
                    <svg class="w-6 h-6 text-blue-600 mr-3 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <h3 class="font-bold text-blue-900 mb-2">💡 Bon à savoir</h3>
                        <p class="text-blue-800 text-sm leading-relaxed">
                            L'assignation d'un coach permettra un suivi personnalisé du sportif. Le coach pourra créer des programmes d'entraînement adaptés et suivre les performances en temps réel.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
