<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Mon Dashboard Sportif') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Message de succès --}}
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Message d'erreur --}}
            @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Section : Informations du sportif --}}
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="text-lg font-semibold mb-4">{{ __("Mes Informations") }}</h3>

                            <div class="flex flex-col items-center mb-6">
                                <div class="h-24 w-24 rounded-full bg-gradient-to-br from-green-400 to-blue-500 flex items-center justify-center text-white font-bold text-3xl mb-3">
                                    {{ strtoupper(substr($sportif->name, 0, 1)) }}
                                </div>
                                <h4 class="text-xl font-bold text-gray-900 dark:text-white">
                                    {{ $sportif->name }} {{ $sportif->prenom }}
                                </h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ $sportif->email }}
                                </p>
                                @if($sportif->numero_de_telephone)
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                        📞 {{ $sportif->numero_de_telephone }}
                                    </p>
                                @endif
                            </div>

                            {{-- Coach assigné --}}
                            <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                                <h4 class="text-sm font-semibold text-gray-600 dark:text-gray-400 mb-3">
                                    Mon Coach
                                </h4>
                                @if($sportif->coach)
                                    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="h-12 w-12 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold">
                                                {{ strtoupper(substr($sportif->coach->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-medium text-gray-900 dark:text-white">
                                                    {{ $sportif->coach->name }} {{ $sportif->coach->prenom }}
                                                </p>
                                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                                    {{ $sportif->coach->email }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center">
                                        <p class="text-gray-500 dark:text-gray-400 text-sm italic">
                                            Aucun coach assigné pour le moment
                                        </p>
                                    </div>
                                @endif
                            </div>

                            {{-- Statistiques --}}
                            <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-4">
                                <h4 class="text-sm font-semibold text-gray-600 dark:text-gray-400 mb-3">
                                    Statistiques
                                </h4>
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-3 text-center">
                                        <p class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                                            {{ $sportif->programmes->count() }}
                                        </p>
                                        <p class="text-xs text-gray-600 dark:text-gray-400">
                                            Programmes
                                        </p>
                                    </div>
                                    <div class="bg-orange-50 dark:bg-orange-900/20 rounded-lg p-3 text-center">
                                        <p class="text-2xl font-bold text-orange-600 dark:text-orange-400">
                                            {{ $sportif->programmes->sum(function($p) { return $p->exercices->count(); }) }}
                                        </p>
                                        <p class="text-xs text-gray-600 dark:text-gray-400">
                                            Exercices
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section : Programmes --}}
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="text-lg font-semibold mb-4">{{ __("Mes Programmes") }}</h3>

                            @forelse($sportif->programmes as $programme)
                                <div class="mb-6 bg-gradient-to-r from-blue-50 to-purple-50 dark:from-gray-700 dark:to-gray-600 rounded-lg p-5 shadow-md hover:shadow-lg transition-shadow">

                                    {{-- En-tête du programme --}}
                                    <div class="flex items-start justify-between mb-4">
                                        <div class="flex-1">
                                            <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">
                                                📋 {{ $programme->titre }}
                                            </h4>
                                            <div class="flex flex-wrap gap-3 text-sm">
                                                <div class="flex items-center text-gray-600 dark:text-gray-300">
                                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                                    </svg>
                                                    <span>Début: {{ \Carbon\Carbon::parse($programme->date_debut)->format('d/m/Y') }}</span>
                                                </div>
                                                <div class="flex items-center text-gray-600 dark:text-gray-300">
                                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                                    </svg>
                                                    <span>Fin: {{ \Carbon\Carbon::parse($programme->date_fin)->format('d/m/Y') }}</span>
                                                </div>
                                                <div class="flex items-center">
                                                    @php
                                                        $now = \Carbon\Carbon::now();
                                                        $debut = \Carbon\Carbon::parse($programme->date_debut);
                                                        $fin = \Carbon\Carbon::parse($programme->date_fin);
                                                    @endphp
                                                    @if($now->lt($debut))
                                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 rounded-full text-xs font-medium">
                                                            À venir
                                                        </span>
                                                    @elseif($now->between($debut, $fin))
                                                        <span class="px-2 py-1 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 rounded-full text-xs font-medium">
                                                            En cours
                                                        </span>
                                                    @else
                                                        <span class="px-2 py-1 bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200 rounded-full text-xs font-medium">
                                                            Terminé
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ml-4 flex-shrink-0">
                                            <span class="inline-flex items-center justify-center h-12 w-12 rounded-full bg-blue-500 text-white font-bold text-lg">
                                                {{ $programme->exercices->count() }}
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Liste des exercices --}}
                                    @if($programme->exercices->isNotEmpty())
                                        <div class="border-t border-blue-200 dark:border-gray-500 pt-4">
                                            <h5 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center">
                                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                                                </svg>
                                                Exercices ({{ $programme->exercices->count() }})
                                            </h5>
                                            <div class="space-y-2">
                                                @foreach($programme->exercices as $exercice)
                                                    <div class="bg-white dark:bg-gray-800 rounded-lg p-4 shadow-sm hover:shadow-md transition-shadow">
                                                        <div class="flex items-start justify-between">
                                                            <div class="flex-1">
                                                                <div class="flex items-center mb-1">
                                                                    <span class="inline-block w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                                                    <h6 class="font-semibold text-gray-900 dark:text-white">
                                                                        {{ $exercice->nom_exercice }}
                                                                    </h6>
                                                                </div>
                                                                <p class="text-sm text-gray-600 dark:text-gray-400 ml-4">
                                                                    {{ $exercice->description }}
                                                                </p>
                                                            </div>
                                                            @if($exercice->pivot->duree)
                                                                <div class="ml-4 flex-shrink-0">
                                                                    <div class="bg-orange-100 dark:bg-orange-900/30 text-orange-800 dark:text-orange-300 px-3 py-1 rounded-full text-sm font-medium">
                                                                        ⏱️ {{ $exercice->pivot->duree }} min
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <div class="border-t border-blue-200 dark:border-gray-500 pt-4">
                                            <p class="text-sm text-gray-500 dark:text-gray-400 italic text-center py-4">
                                                Aucun exercice dans ce programme
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="text-center py-12">
                                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-700 mb-4">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                                        Aucun programme assigné
                                    </h4>
                                    <p class="text-gray-500 dark:text-gray-400">
                                        Votre coach ne vous a pas encore assigné de programme d'entraînement.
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