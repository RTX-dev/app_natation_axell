<x-app-layout>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- HERO / HEADER avec vagues --}}
    <div class="relative bg-gradient-to-br from-teal-500 via-teal-600 to-blue-700 pt-24 pb-20 mb-16 overflow-hidden">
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

        <div class="max-w-5xl mx-auto px-4 text-center relative z-10">
            <div class="inline-block p-2 bg-white/10 backdrop-blur-sm rounded-2xl mb-6">
                <svg class="w-16 h-16 text-white mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
            </div>

            <h1 class="text-5xl sm:text-6xl font-extrabold text-white mb-4 tracking-tight">
                Assigner des Programmes
            </h1>
            <p class="text-teal-100 text-xl max-w-2xl mx-auto font-light">
                Créez un plan d'entraînement personnalisé pour votre sportif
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
        <div class="max-w-5xl mx-auto px-4 relative z-20">

            {{-- CARTE INFO SPORTIF --}}
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden mb-8">
                <div class="bg-gradient-to-br from-teal-50 via-blue-50 to-purple-50 p-8 border-b-4 border-teal-500">
                    <div class="flex items-center space-x-6">
                        <div class="relative">
                            <div class="h-24 w-24 rounded-2xl bg-gradient-to-br from-teal-500 to-teal-600 flex items-center justify-center text-white font-bold text-4xl shadow-xl">
                                {{ strtoupper(substr($sportif->name, 0, 1)) }}
                            </div>
                            <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-green-500 rounded-full border-4 border-white flex items-center justify-center shadow-lg">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>

                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-2">
                                <h3 class="text-3xl font-bold text-gray-900">
                                    {{ $sportif->name }} {{ $sportif->prenom }}
                                </h3>
                                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-bold bg-teal-500 text-white shadow-md">
                                    <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                    Sportif
                                </span>
                            </div>
                            <p class="text-gray-700 text-lg flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                {{ $sportif->email }}
                            </p>
                            <div class="mt-3 inline-flex items-center px-4 py-2 bg-white rounded-xl shadow-sm border border-gray-200">
                                <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span class="text-sm font-semibold text-gray-700">
                                    {{ count($programmesAssignes) }} programme(s) actuellement assigné(s)
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- FORMULAIRE --}}
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
                <div class="bg-gradient-to-r from-teal-500 to-blue-600 px-8 py-6">
                    <h3 class="text-2xl font-bold text-white flex items-center">
                        <svg class="w-7 h-7 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        Sélectionner les programmes
                    </h3>
                    <p class="text-teal-100 mt-2">
                        Cochez les programmes d'entraînement à assigner au sportif
                    </p>
                </div>

                <div class="p-8">
                    <form method="POST" action="{{ route('sportif.assigner-programmes.store', $sportif->id) }}">
                        @csrf

                        {{-- Messages d'erreur --}}
                        @if($errors->any())
                            <div class="mb-8 bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 rounded-xl p-6 shadow-lg">
                                <div class="flex items-start">
                                    <svg class="w-6 h-6 text-red-600 mr-3 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                    <div>
                                        <h4 class="font-bold text-red-900 mb-2">Erreurs détectées</h4>
                                        <ul class="list-disc list-inside space-y-1 text-red-700">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Liste des programmes --}}
                        @if($programmes->isEmpty())
                            <div class="text-center py-16 bg-gradient-to-br from-gray-50 to-blue-50 rounded-2xl border-2 border-dashed border-gray-300">
                                <svg class="w-24 h-24 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p class="text-gray-500 text-lg font-medium mb-4">Aucun programme disponible</p>
                                <a href="/ajout-programme" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-teal-500 to-blue-600 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition duration-300">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    Créer un nouveau programme
                                </a>
                            </div>
                        @else
                            <div class="space-y-4 mb-8">
                                @foreach($programmes as $programme)
                                    <div class="group bg-gradient-to-br from-gray-50 to-blue-50 rounded-2xl border-2 border-gray-200 hover:border-teal-400 transition duration-300 overflow-hidden hover:shadow-xl">
                                        <label class="flex items-start p-6 cursor-pointer">
                                            {{-- Checkbox --}}
                                            <div class="relative flex-shrink-0 mr-5 mt-1">
                                                <input
                                                    type="checkbox"
                                                    name="programmes[]"
                                                    value="{{ $programme->id }}"
                                                    {{ in_array($programme->id, $programmesAssignes) ? 'checked' : '' }}
                                                    class="peer h-7 w-7 text-teal-600 border-3 border-gray-300 rounded-lg focus:ring-4 focus:ring-teal-200 cursor-pointer transition"
                                                >
                                                <div class="absolute inset-0 bg-teal-500 rounded-lg opacity-0 peer-checked:opacity-10"></div>
                                            </div>

                                            {{-- Contenu --}}
                                            <div class="flex-1 min-w-0">
                                                {{-- En-tête --}}
                                                <div class="flex items-start justify-between mb-4">
                                                    <div class="flex-1">
                                                        <h4 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-teal-600 transition flex items-center">
                                                            <span class="text-2xl mr-2">📋</span>
                                                            {{ $programme->titre }}
                                                        </h4>
                                                        <div class="flex flex-wrap gap-3 text-sm text-gray-600">
                                                            <span class="inline-flex items-center px-3 py-1 bg-white rounded-lg shadow-sm border border-gray-200">
                                                                <svg class="w-4 h-4 mr-1.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                                </svg>
                                                                Du {{ \Carbon\Carbon::parse($programme->date_debut)->format('d/m/Y') }}
                                                            </span>
                                                            <span class="inline-flex items-center px-3 py-1 bg-white rounded-lg shadow-sm border border-gray-200">
                                                                <svg class="w-4 h-4 mr-1.5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                                </svg>
                                                                au {{ \Carbon\Carbon::parse($programme->date_fin)->format('d/m/Y') }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <span class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-bold bg-teal-500 text-white shadow-md ml-4 flex-shrink-0">
                                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                                        </svg>
                                                        {{ $programme->exercices->count() }} exercices
                                                    </span>
                                                </div>

                                                {{-- Liste des exercices --}}
                                                @if($programme->exercices->isNotEmpty())
                                                    <div class="mt-5 pl-5 border-l-4 border-teal-400 bg-white/60 rounded-r-xl p-4">
                                                        <p class="text-sm font-bold text-teal-700 mb-3 flex items-center">
                                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                            </svg>
                                                            Exercices inclus :
                                                        </p>
                                                        <div class="flex flex-wrap gap-2">
                                                            @foreach($programme->exercices->take(8) as $exercice)
                                                                <span class="inline-flex items-center px-3 py-2 rounded-xl text-sm bg-white text-gray-800 border-2 border-gray-200 hover:border-teal-400 transition shadow-sm hover:shadow-md font-medium">
                                                                    <span class="w-2 h-2 bg-teal-500 rounded-full mr-2"></span>
                                                                    {{ $exercice->nom_exercice }}
                                                                    @if($exercice->pivot->duree)
                                                                        <span class="ml-2 px-2 py-0.5 bg-orange-100 text-orange-700 rounded-lg text-xs font-bold">
                                                                            {{ $exercice->pivot->duree }}min
                                                                        </span>
                                                                    @endif
                                                                </span>
                                                            @endforeach
                                                            @if($programme->exercices->count() > 8)
                                                                <span class="inline-flex items-center px-3 py-2 rounded-xl text-sm bg-gray-200 text-gray-700 font-semibold">
                                                                    +{{ $programme->exercices->count() - 8 }} autres
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endif

                                                {{-- Badge si déjà assigné --}}
                                                @if(in_array($programme->id, $programmesAssignes))
                                                    <div class="mt-4 inline-flex items-center px-4 py-2 bg-green-100 text-green-700 rounded-xl font-semibold text-sm shadow-sm">
                                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                        </svg>
                                                        Actuellement assigné
                                                    </div>
                                                @endif
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Info supplémentaire --}}
                            <div class="mb-8 bg-gradient-to-r from-blue-50 to-purple-50 border-l-4 border-blue-500 rounded-xl p-6 shadow-sm">
                                <div class="flex items-start">
                                    <svg class="w-6 h-6 text-blue-600 mr-3 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                                    <div>
                                        <h4 class="font-bold text-blue-900 mb-2">💡 Conseil</h4>
                                        <p class="text-blue-800 text-sm leading-relaxed">
                                            Vous pouvez assigner plusieurs programmes à un sportif. Les programmes déjà assignés restent cochés pour faciliter la gestion.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- BOUTONS D'ACTION --}}
                        <div class="flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0 sm:space-x-4 pt-8 border-t-2 border-gray-200">
                            <a
                                href="{{ route('dashboard') }}"
                                class="w-full sm:w-auto px-8 py-4 bg-gray-100 text-gray-700 rounded-2xl font-semibold text-lg hover:bg-gray-200 transition duration-300 flex items-center justify-center shadow-sm hover:shadow-md"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                Retour au dashboard
                            </a>

                            <button
                                type="submit"
                                class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-600 text-white rounded-2xl font-bold text-lg hover:from-teal-600 hover:to-blue-700 transition duration-300 flex items-center justify-center shadow-xl hover:shadow-2xl transform hover:scale-105"
                            >
                                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
