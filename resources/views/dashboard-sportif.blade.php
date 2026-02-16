<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-deepblue dark:text-gray-200 leading-tight">
            {{ __('Mon Dashboard Sportif') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Message de succès --}}
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Message d'erreur --}}
            @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Section : Informations du sportif --}}
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-2xl border border-gray-100 dark:border-gray-700">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="text-lg font-bold text-deepblue dark:text-white mb-6 border-b pb-2 border-gray-100 dark:border-gray-700">{{ __("Mes Informations") }}</h3>

                            <div class="flex flex-col items-center mb-8">
                                <div class="h-28 w-28 rounded-full bg-gradient-to-br from-deepblue to-deepblueLight flex items-center justify-center text-white font-bold text-4xl mb-4 shadow-md ring-4 ring-white dark:ring-gray-800">
                                    {{ strtoupper(substr($sportif->name, 0, 1)) }}
                                </div>
                                <h4 class="text-2xl font-bold text-deepblue dark:text-white">
                                    {{ $sportif->name }} {{ $sportif->prenom }}
                                </h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">
                                    {{ $sportif->email }}
                                </p>
                                @if($sportif->numero_de_telephone)
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2 flex items-center bg-gray-50 dark:bg-gray-700 px-3 py-1 rounded-full">
                                        <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                        {{ $sportif->numero_de_telephone }}
                                    </p>
                                @endif
                            </div>

                            {{-- Coach assigné --}}
                            <div class="pt-2">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-4">
                                    Mon Coach
                                </h4>
                                @if($sportif->coach)
                                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-700 dark:to-gray-800 rounded-xl p-4 border border-blue-100 dark:border-gray-600">
                                        <div class="flex items-center space-x-4">
                                            <div class="h-12 w-12 rounded-full bg-deepblue flex items-center justify-center text-white font-bold shadow-sm">
                                                {{ strtoupper(substr($sportif->coach->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-deepblue dark:text-white">
                                                    {{ $sportif->coach->name }} {{ $sportif->coach->prenom }}
                                                </p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                                    {{ $sportif->coach->email }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-6 text-center border border-dashed border-gray-300 dark:border-gray-600">
                                        <p class="text-gray-500 dark:text-gray-400 text-sm italic">
                                            Aucun coach assigné pour le moment
                                        </p>
                                    </div>
                                @endif
                            </div>

                            {{-- Statistiques --}}
                            <div class="pt-6 mt-6 border-t border-gray-100 dark:border-gray-700">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-4">
                                    Statistiques
                                </h4>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="bg-deepbeige/30 dark:bg-orange-900/20 rounded-xl p-4 text-center border border-deepbeige/50">
                                        <p class="text-3xl font-bold text-deepblue dark:text-orange-400">
                                            {{ $sportif->programmes->count() }}
                                        </p>
                                        <p class="text-xs font-medium text-gray-600 dark:text-gray-400 mt-1">
                                            Programmes
                                        </p>
                                    </div>
                                    <div class="bg-deepcoral/20 dark:bg-purple-900/20 rounded-xl p-4 text-center border border-deepcoral/30">
                                        <p class="text-3xl font-bold text-deepcoral dark:text-purple-400">
                                            {{ $sportif->programmes->sum(function($p) { return $p->exercices->count(); }) }}
                                        </p>
                                        <p class="text-xs font-medium text-gray-600 dark:text-gray-400 mt-1">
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
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-2xl border border-gray-100 dark:border-gray-700 min-h-full">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <div class="flex items-center justify-between mb-6 border-b pb-2 border-gray-100 dark:border-gray-700">
                                <h3 class="text-lg font-bold text-deepblue dark:text-white">{{ __("Mes Programmes") }}</h3>
                                <span class="bg-deepblue text-white text-xs font-bold px-2 py-1 rounded-md">{{ $sportif->programmes->count() }}</span>
                            </div>

                            @forelse($sportif->programmes as $programme)
                                <div class="mb-8 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-all duration-300">

                                    {{-- En-tête du programme --}}
                                    <div class="bg-gray-50 dark:bg-gray-700/50 p-5 border-b border-gray-100 dark:border-gray-700">
                                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                            <div class="flex-1">
                                                <div class="flex items-center gap-3 mb-2">
                                                    <h4 class="text-xl font-bold text-deepblue dark:text-white">
                                                        {{ $programme->titre }}
                                                    </h4>
                                                    @php
                                                        $now = \Carbon\Carbon::now();
                                                        $debut = \Carbon\Carbon::parse($programme->date_debut);
                                                        $fin = \Carbon\Carbon::parse($programme->date_fin);
                                                    @endphp
                                                    @if($now->lt($debut))
                                                        <span class="px-2.5 py-0.5 bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 rounded-full text-xs font-bold uppercase tracking-wide">
                                                            À venir
                                                        </span>
                                                    @elseif($now->between($debut, $fin))
                                                        <span class="px-2.5 py-0.5 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 rounded-full text-xs font-bold uppercase tracking-wide">
                                                            En cours
                                                        </span>
                                                    @else
                                                        <span class="px-2.5 py-0.5 bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200 rounded-full text-xs font-bold uppercase tracking-wide">
                                                            Terminé
                                                        </span>
                                                    @endif
                                                </div>

                                                <div class="flex flex-wrap gap-4 text-sm text-gray-500 dark:text-gray-400">
                                                    <div class="flex items-center">
                                                        <svg class="w-4 h-4 mr-1.5 text-deepblueLight" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                        <span>Du <span class="font-medium text-gray-700 dark:text-gray-300">{{ \Carbon\Carbon::parse($programme->date_debut)->format('d/m/Y') }}</span></span>
                                                    </div>
                                                    <div class="flex items-center">
                                                        <svg class="w-4 h-4 mr-1.5 text-deepblueLight" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                        <span>Au <span class="font-medium text-gray-700 dark:text-gray-300">{{ \Carbon\Carbon::parse($programme->date_fin)->format('d/m/Y') }}</span></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-2 bg-white dark:bg-gray-800 px-3 py-1.5 rounded-lg shadow-sm border border-gray-100 dark:border-gray-600">
                                                <span class="text-xs font-bold text-gray-500 uppercase">Exercices</span>
                                                <span class="inline-flex items-center justify-center h-6 w-6 rounded-full bg-deepblueLight text-white font-bold text-xs">
                                                    {{ $programme->exercices->count() }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Liste des exercices --}}
                                    <div class="p-5">
                                        @if($programme->exercices->isNotEmpty())
                                            <div class="space-y-3">
                                                @foreach($programme->exercices as $exercice)
                                                    <div class="group bg-white dark:bg-gray-800 rounded-lg border border-gray-100 dark:border-gray-700 p-4 hover:border-deepblueLight/50 transition-colors">
                                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                                            <div class="flex-1">
                                                                <div class="flex items-center mb-1">
                                                                    <span class="inline-block w-2 h-2 bg-deepcoral rounded-full mr-2.5"></span>
                                                                    <h6 class="font-bold text-gray-900 dark:text-white group-hover:text-deepblue transition-colors">
                                                                        {{ $exercice->nom_exercice }}
                                                                    </h6>
                                                                </div>
                                                                <p class="text-sm text-gray-500 dark:text-gray-400 ml-4.5 line-clamp-2">
                                                                    {{ $exercice->description }}
                                                                </p>
                                                            </div>
                                                            @if($exercice->pivot->duree)
                                                                <div class="ml-4.5 sm:ml-0 flex-shrink-0">
                                                                    <div class="inline-flex items-center bg-deepbeige/30 dark:bg-orange-900/30 text-deepblue dark:text-orange-300 px-3 py-1 rounded-full text-xs font-bold border border-deepbeige/50">
                                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                                        {{ $exercice->pivot->duree }} min
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-center py-6 bg-gray-50 dark:bg-gray-700/30 rounded-lg border border-dashed border-gray-200 dark:border-gray-600">
                                                <p class="text-sm text-gray-500 dark:text-gray-400 italic">
                                                    Aucun exercice dans ce programme
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-16 bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-dashed border-gray-300 dark:border-gray-600">
                                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-white dark:bg-gray-800 shadow-sm mb-4">
                                        <svg class="w-10 h-10 text-gray-300 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                        </svg>
                                    </div>
                                    <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">
                                        Aucun programme assigné
                                    </h4>
                                    <p class="text-gray-500 dark:text-gray-400 max-w-md mx-auto">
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
