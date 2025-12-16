<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Assigner des programmes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    {{-- Informations du sportif --}}
                    <div class="mb-8 bg-gradient-to-r from-blue-50 to-purple-50 dark:from-gray-700 dark:to-gray-600 rounded-lg p-6">
                        <div class="flex items-center space-x-4">
                            <div class="h-16 w-16 rounded-full bg-green-500 flex items-center justify-center text-white font-bold text-2xl">
                                {{ strtoupper(substr($sportif->name, 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">
                                    {{ $sportif->name }} {{ $sportif->prenom }}
                                </h3>
                                <p class="text-gray-600 dark:text-gray-300">
                                    {{ $sportif->email }}
                                </p>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 mt-2">
                                    Sportif
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Formulaire --}}
                    <form method="POST" action="{{ route('sportif.assigner-programmes.store', $sportif->id) }}">
                        @csrf

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">
                                Sélectionner les programmes à assigner
                            </label>

                            @if($programmes->isEmpty())
                                <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                                    <p>Aucun programme disponible.</p>
                                    <a href="/ajout-programme" class="text-blue-600 hover:text-blue-700 mt-2 inline-block">
                                        Créer un nouveau programme
                                    </a>
                                </div>
                            @else
                                <div class="space-y-3">
                                    @foreach($programmes as $programme)
                                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                            <label class="flex items-start cursor-pointer">
                                                <input
                                                    type="checkbox"
                                                    name="programmes[]"
                                                    value="{{ $programme->id }}"
                                                    {{ in_array($programme->id, $programmesAssignes) ? 'checked' : '' }}
                                                    class="mt-1 h-5 w-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                                >
                                                <div class="ml-4 flex-1">
                                                    <div class="flex items-center justify-between">
                                                        <h4 class="text-lg font-semibold text-gray-900 dark:text-white">
                                                            📋 {{ $programme->titre }}
                                                        </h4>
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                            {{ $programme->exercices->count() }} exercices
                                                        </span>
                                                    </div>
                                                    <div class="mt-2 flex flex-wrap gap-3 text-sm text-gray-600 dark:text-gray-300">
                                                        <span>
                                                            📅 Du {{ \Carbon\Carbon::parse($programme->date_debut)->format('d/m/Y') }}
                                                        </span>
                                                        <span>
                                                            au {{ \Carbon\Carbon::parse($programme->date_fin)->format('d/m/Y') }}
                                                        </span>
                                                    </div>

                                                    {{-- Liste des exercices --}}
                                                    @if($programme->exercices->isNotEmpty())
                                                        <div class="mt-3 pl-4 border-l-2 border-gray-300 dark:border-gray-500">
                                                            <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1">
                                                                Exercices inclus :
                                                            </p>
                                                            <div class="flex flex-wrap gap-2">
                                                                @foreach($programme->exercices->take(5) as $exercice)
                                                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-600">
                                                                        {{ $exercice->nom_exercice }}
                                                                        @if($exercice->pivot->duree)
                                                                            <span class="ml-1 text-orange-600 dark:text-orange-400">
                                                                                ({{ $exercice->pivot->duree }}min)
                                                                            </span>
                                                                        @endif
                                                                    </span>
                                                                @endforeach
                                                                @if($programme->exercices->count() > 5)
                                                                    <span class="text-xs text-gray-500 dark:text-gray-400">
                                                                        +{{ $programme->exercices->count() - 5 }} autres
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        {{-- Messages d'erreur --}}
                        @if($errors->any())
                            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                                <ul class="list-disc list-inside">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Boutons d'action --}}
                        <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                            <a
                                href="{{ route('dashboard') }}"
                                class="inline-flex items-center px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold rounded-lg transition"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                Retour
                            </a>

                            <button
                                type="submit"
                                class="inline-flex items-center px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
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