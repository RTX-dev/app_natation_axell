<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Assigner un coach') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{-- Info du sportif --}}
                    <div class="mb-6 bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                        <h3 class="text-lg font-semibold mb-2">Sportif</h3>
                        <div class="flex items-center space-x-3">
                            <div class="h-12 w-12 rounded-full bg-green-500 flex items-center justify-center text-white font-bold">
                                {{ strtoupper(substr($sportif->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-medium">{{ $sportif->name }} {{ $sportif->prenom }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $sportif->email }}</p>
                            </div>
                        </div>

                        @if($sportif->coach)
                            <div class="mt-3 text-sm text-blue-600 dark:text-blue-400">
                                Coach actuel : {{ $sportif->coach->name }} {{ $sportif->coach->prenom }}
                            </div>
                        @endif
                    </div>

                    {{-- Formulaire --}}
                    <form method="POST" action="{{ route('sportif.assigner-coach.store', $sportif->id) }}">
                        @csrf

                        <div class="mb-6">
                            <label for="coach_id" class="block text-sm font-medium mb-2">
                                Sélectionner un coach
                            </label>
                            <select
                                id="coach_id"
                                name="coach_id"
                                required
                                class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            >
                                <option value="">-- Choisir un coach --</option>
                                @foreach($coachs as $coach)
                                    <option
                                        value="{{ $coach->id }}"
                                        {{ $sportif->coatch_id == $coach->id ? 'selected' : '' }}
                                    >
                                        {{ $coach->name }} {{ $coach->prenom }} ({{ $coach->sportifs->count() }} sportifs)
                                    </option>
                                @endforeach
                            </select>
                            @error('coach_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end space-x-3">
                            <a
                                href="{{ route('dashboard') }}"
                                class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-md hover:bg-gray-400 dark:hover:bg-gray-500"
                            >
                                Annuler
                            </a>
                            <button
                                type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
                            >
                                Assigner le coach
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>