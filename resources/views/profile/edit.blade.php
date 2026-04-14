<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Profile') }}
        </h2>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
              integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
              crossorigin=""/>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ __('Profile Information') }}</h3>
                    <div class="mt-6 grid grid-cols-2 gap-4">

                        {{-- Compte créé + ID côte à côte --}}
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Compte créé le') }}</p>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $user->created_at }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('ID') }}</p>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $user->id }}</p>
                        </div>

                        {{-- Nom + Prénom côte à côte --}}
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Nom') }}</p>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $user->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Prénom') }}</p>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $user->prenom }}</p>
                        </div>

                        {{-- Téléphone + Email côte à côte --}}
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Téléphone') }}</p>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $user->numero_de_telephone ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Email') }}</p>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $user->email }}</p>
                        </div>

                        {{-- Adresse sur toute la largeur --}}
                        <div class="col-span-2">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Adresse') }}</p>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                @if($user->adresse)
                                    {{ $user->adresse->numero_rue }} {{ $user->adresse->nom_voie }},
                                    {{ $user->adresse->code_postal }} {{ $user->adresse->commune }}
                                @else
                                    —
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                @if($user->adresse)
                    <div id="map" style="height: 300px; border-radius: 12px; margin-top: 40px;"></div>

                    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
                            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
                            crossorigin=""></script>
                    <script>
                        var map = L.map('map').setView([{{ $user->adresse->latitude }}, {{ $user->adresse->longitude }}], 13);

                        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '© OpenStreetMap'
                        }).addTo(map);

                        L.marker([{{ $user->adresse->latitude }}, {{ $user->adresse->longitude }}]).addTo(map);
                    </script>
                @else
                    <p class="text-sm text-gray-500">Aucune adresse enregistrée.</p>
                @endif


            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
