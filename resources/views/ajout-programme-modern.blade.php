<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/form-modern.css') }}">
    <title>{{ isset($programme) ? 'Modifier' : 'Créer' }} un Programme - DeepBlue</title>
</head>
<body>
<h1>{{ isset($programme) ? 'Modifier' : 'Créer' }} un Programme d'Entraînement</h1>

<!-- Messages -->
@if (session('error'))
    <div class="alert-danger">
        <p>{{ session('error') }}</p>
    </div>
@endif

@if (session('success'))
    <div class="alerte success">
        <p>✓ Le programme a été enregistré avec succès !</p>
    </div>
@endif

@if ($errors->any())
    <div class="alert-danger">
        <h4>⚠️ Erreurs dans le formulaire</h4>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Formulaire -->
<form method="POST" action="{{ isset($programme) ? '/modifier-programme' : '/ajout-programme' }}">
    @csrf

    @if (isset($programme))
        <input type="hidden" name="programme_id" value="{{ $programme->id }}">
    @endif

    <!-- Informations de base -->
    <ul>
        <li class="full-width">
            <label for="titre" class="required">Nom du programme</label>
            <input
                id="titre"
                type="text"
                name="titre"
                value="{{ old('titre', $programme->titre ?? '') }}"
                placeholder="Ex: Programme préparation compétition"
                required />
        </li>

        <li>
            <label for="debut" class="required">Date de début</label>
            <input
                id="debut"
                type="date"
                name="date_debut"
                value="{{ old('date_debut', isset($programme) && $programme->date_debut ? (\Carbon\Carbon::parse($programme->date_debut)->format('Y-m-d')) : '') }}"
                required />
        </li>

        <li>
            <label for="fin" class="required">Date de fin</label>
            <input
                id="fin"
                type="date"
                name="date_fin"
                value="{{ old('date_fin', isset($programme) && $programme->date_fin ? (\Carbon\Carbon::parse($programme->date_fin)->format('Y-m-d')) : '') }}"
                required>
        </li>
    </ul>

    <!-- Section Exercices -->
    <h2>Exercices du Programme</h2>
    <p style="color: #6b7280; margin-bottom: 20px;">Sélectionnez les exercices à inclure dans ce programme</p>

    <ul id="liste-exercices">
        @if(isset($programme))
            @foreach($programme->exercices as $exerciceProgramme)
                <li class="exercice-item">
                    <select name="exercices[]">
                        <option value="">-- Choisir un exercice --</option>
                        @foreach($exercices as $exercice)
                            <option value="{{ $exercice->id }}" {{ $exercice->id == $exerciceProgramme->id ? 'selected' : '' }}>
                                {{ $exercice->nom_exercice }}
                                @if($exercice->duree)
                                    ({{ $exercice->duree }} min)
                                @endif
                            </option>
                        @endforeach
                    </select>
                    <button type="button" class="btn-supprimer">Supprimer</button>
                </li>
            @endforeach
        @endif
    </ul>

    <!-- Boutons d'action pour les exercices -->
    <div class="button-group">
        <button id="ajouter-exercice" type="button">+ Ajouter un exercice</button>
        <input type="submit" value="{{ isset($programme) ? 'Enregistrer les modifications' : 'Créer le programme' }}" name="submit">
    </div>
</form>

<!-- Template pour les nouveaux exercices -->
<template id="exercice-template">
    <li class="exercice-item">
        <select name="exercices[]">
            <option value="">-- Choisir un exercice --</option>
            @foreach($exercices as $exercice)
                <option value="{{ $exercice->id }}">
                    {{ $exercice->nom_exercice }}
                    @if($exercice->duree)
                        ({{ $exercice->duree }} min)
                    @endif
                </option>
            @endforeach
        </select>
        <button type="button" class="btn-supprimer">Supprimer</button>
    </li>
</template>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ul = document.getElementById('liste-exercices');
        const btnAjouter = document.getElementById('ajouter-exercice');
        const template = document.getElementById('exercice-template');

        // Ajouter un exercice
        btnAjouter.addEventListener('click', function () {
            const clone = document.importNode(template.content, true);
            ul.appendChild(clone);

            // Focus sur le select ajouté
            const lastSelect = ul.querySelector('li.exercice-item:last-of-type select');
            if (lastSelect) lastSelect.focus();
        });

        // Supprimer un exercice (event delegation)
        ul.addEventListener('click', function (event) {
            if (event.target && event.target.matches('.btn-supprimer')) {
                const li = event.target.closest('li.exercice-item');
                if (li) {
                    // Animation de suppression
                    li.style.opacity = '0';
                    li.style.transform = 'translateX(-20px)';
                    setTimeout(() => li.remove(), 200);
                }
            }
        });

        // Validation des dates
        const dateDebut = document.getElementById('debut');
        const dateFin = document.getElementById('fin');

        dateDebut.addEventListener('change', function() {
            dateFin.min = this.value;
        });

        dateFin.addEventListener('change', function() {
            if (dateDebut.value && this.value < dateDebut.value) {
                alert('La date de fin doit être postérieure à la date de début');
                this.value = '';
            }
        });
    });
</script>

<style>
    /* Transitions pour les suppressions */
    .exercice-item {
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    /* Style pour les boutons secondaires */
    .button.secondary {
        background: white;
        color: #0066cc;
        border: 2px solid #d1d5db;
        box-shadow: none;
    }

    .button.secondary:hover {
        background: #f9fafb;
        border-color: #0066cc;
    }
</style>
</body>
</html>
