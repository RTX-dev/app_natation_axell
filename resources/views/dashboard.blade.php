<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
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

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Section : Liste des coachs --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-semibold mb-4">{{ __("Liste des coach") }}</h3>

                        <div class="space-y-4">
                            @forelse($coachs as $coach)
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 shadow">
                                    <div class="flex items-center space-x-3 mb-3">
                                        <div class="flex-shrink-0">
                                            <div class="h-12 w-12 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-lg">
                                                {{ strtoupper(substr($coach->name, 0, 1)) }}
                                            </div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                                {{ $coach->name }} {{ $coach->prenom }}
                                            </p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                                {{ $coach->email }}
                                            </p>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 mt-1">
                                                Coach
                                            </span>
                                        </div>
                                    </div>
                                    
                                    {{-- Liste des sportifs du coach --}}
                                    @if($coach->sportifs->isNotEmpty())
                                        <div class="mt-3 pl-4 border-l-2 border-blue-300 dark:border-blue-600">
                                            <p class="text-xs font-semibold text-gray-600 dark:text-gray-400 mb-2">
                                                Sportifs assignés ({{ $coach->sportifs->count() }}) :
                                            </p>
                                            <div class="space-y-1">
                                                @foreach($coach->sportifs as $sportif)
                                                    <div class="text-xs text-gray-600 dark:text-gray-400 flex items-center">
                                                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                                        {{ $sportif->name }} {{ $sportif->prenom }}
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-xs text-gray-500 dark:text-gray-500 italic mt-2 pl-4">
                                            Aucun sportif assigné
                                        </p>
                                    @endif
                                </div>
                            @empty
                                <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                                    Aucun coach trouvé
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Section : Liste des sportifs --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-semibold mb-4">{{ __("Liste des sportifs") }}</h3>

                        <div class="space-y-3">
                            @forelse($sportifs as $sportif)
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 shadow hover:shadow-lg transition-shadow">
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                        {{-- Informations du sportif --}}
                                        <div class="flex items-center space-x-3 flex-1 min-w-0">
                                            <div class="flex-shrink-0">
                                                <div class="h-12 w-12 rounded-full bg-green-500 flex items-center justify-center text-white font-bold text-lg">
                                                    {{ strtoupper(substr($sportif->name, 0, 1)) }}
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                                    {{ $sportif->name }} {{ $sportif->prenom }}
                                                </p>
                                                <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                                    {{ $sportif->email }}
                                                </p>

                                                {{-- Afficher le coach assigné --}}
                                                @if($sportif->coach)
                                                    <div class="mt-2 flex items-center text-xs text-blue-600 dark:text-blue-400">
                                                        <svg class="w-3 h-3 mr-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                                        </svg>
                                                        <span class="truncate">Coach: {{ $sportif->coach->name }} {{ $sportif->coach->prenom }}</span>
                                                    </div>
                                                @else
                                                    <p class="text-xs text-gray-400 dark:text-gray-500 italic mt-2">
                                                        Aucun coach assigné
                                                    </p>
                                                @endif

                                                @if($sportif->numero_de_telephone)
                                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                                                        📞 {{ $sportif->numero_de_telephone }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>

                                        {{-- Boutons d'action --}}
                                        <div class="flex flex-wrap sm:flex-nowrap gap-2 sm:ml-3">
                                            {{-- Bouton assigner coach --}}
                                            <a
                                                href="{{ route('sportif.assigner-coach', $sportif->id) }}"
                                                class="inline-flex items-center justify-center px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-md transition whitespace-nowrap"
                                                title="Assigner un coach"
                                            >
                                                <svg class="w-4 h-4 sm:mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                </svg>
                                                <span class="hidden sm:inline">{{ $sportif->coach ? 'Changer' : 'Assigner' }}</span>
                                            </a>

                                            {{-- Bouton assigner programmes --}}
                                            <a
                                                href="{{ route('sportif.assigner-programmes', $sportif->id) }}"
                                                class="inline-flex items-center justify-center px-3 py-1.5 bg-purple-600 hover:bg-purple-700 text-white text-xs font-medium rounded-md transition whitespace-nowrap"
                                                title="Gérer les programmes"
                                            >
                                                <svg class="w-4 h-4 sm:mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                                <span class="hidden sm:inline">Programmes</span>
                                            </a>

                                            {{-- Bouton supprimer --}}
                                            <form
                                                method="POST"
                                                action="{{ route('sportif.supprimer', $sportif->id) }}"
                                                onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer {{ $sportif->name }} {{ $sportif->prenom }} ? Cette action est irréversible.');"
                                                class="inline-block"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center justify-center px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-md transition whitespace-nowrap"
                                                    title="Supprimer le sportif"
                                                >
                                                    <svg class="w-4 h-4 sm:mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    <span class="hidden sm:inline">Supprimer</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                                    Aucun sportif trouvé
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>