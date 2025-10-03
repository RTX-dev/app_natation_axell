<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/form-programme.css') }}">
    <title>{{ isset($programme) ? 'Modifier' : 'Ajouter' }} un programme</title>
</head>
<body>
<h1>{{ isset($programme) ? 'Modifier' : 'Ajouter' }} un programme d'entrainement</h1>

@if (session('error'))
    <p>{{ session('error') }}</p>
@endif
@if (session('success'))
    <p>Les données ont bien été enregistrées</p>
@endif
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ isset($programme) ? '/modifier-programme' : '/ajout-programme' }}">
    @csrf

    @if (isset($programme))
        <input type="hidden" name="programme_id" value="{{ $programme->id }}">
    @endif

    <ul>
        <li>
            <label for="titre">Nom du programme</label>
            <input id="titre" type="text" name="titre" value="{{ old('titre', $programme->titre ?? '') }}"/>
        </li>
        <li>
            <label for="debut">Début du programme</label>
            <input id="debut" type="date" name="date_debut" value="{{ old('date_debut', isset($programme) && $programme->date_debut ? (\Carbon\Carbon::parse($programme->date_debut)->format('Y-m-d')) : '') }}" />
        </li>
        <li>
            <label for="fin">Fin du programme</label>
            <input id="fin" type="date" name="date_fin" value="{{ old('date_fin', isset($programme) && $programme->date_fin ? (\Carbon\Carbon::parse($programme->date_fin)->format('Y-m-d')) : '') }}">
        </li>
    </ul>

    <h2>Exercices</h2>
    <!-- Liste qui contiendra les li des exercices (existants + ajoutés dynamiquement) -->
    <ul id="liste-exercices">
        @if(isset($programme))
            @foreach($programme->exercices as $exerciceProgramme)
                <li class="exercice-item">
                    <select name="exercices[]">
                        @foreach($exercices as $exercice)
                            <option value="{{ $exercice->id }}" {{ $exercice->id == $exerciceProgramme->id ? 'selected' : '' }}>
                                {{ $exercice->nom_exercice }}
                            </option>
                        @endforeach
                    </select>
                    <button type="button" class="btn-supprimer">✕ Supprimer</button>
                </li>
            @endforeach
        @endif
    </ul>

    <button id="ajouter-exercice" type="button">Exercice +</button>
    <input type="submit" value="Valider" name="submit">
</form>

<!-- Template clonable côté JS pour ajouter un nouvel exercice proprement -->
<template id="exercice-template">
    <li class="exercice-item">
        <select name="exercices[]">
            @foreach($exercices as $exercice)
                <option value="{{ $exercice->id }}">{{ $exercice->nom_exercice }}</option>
            @endforeach
        </select>
        <button type="button" class="btn-supprimer">✕ Supprimer</button>
    </li>
</template>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ul = document.getElementById('liste-exercices');
        const btnAjouter = document.getElementById('ajouter-exercice');
        const template = document.getElementById('exercice-template');

        // Ajout : on clone le template et on l'ajoute à la liste
        btnAjouter.addEventListener('click', function () {
            const clone = document.importNode(template.content, true);
            ul.appendChild(clone);

            // focus sur le select ajouté (facultatif)
            const lastSelect = ul.querySelector('li.exercice-item:last-of-type select');
            if (lastSelect) lastSelect.focus();
        });

        // Suppression : event delegation pour gérer existants + ajoutés
        ul.addEventListener('click', function (event) {
            if (event.target && event.target.matches('.btn-supprimer')) {
                const li = event.target.closest('li.exercice-item');
                if (li) li.remove();
            }
        });
    });
</script>
</body>
</html>
