<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Créer un nouvel exercice d'entraînement">
    <link rel="stylesheet" href="{{ asset('css/form-modern.css') }}">
    <title>Créer un Exercice - DeepBlue</title>
</head>
<body>
<h1>Créer un Exercice</h1>

<!-- Messages d'alerte -->
@if (session('success'))
    <div class="alerte success">
        <p>✓ L'exercice a été créé avec succès !</p>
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
<form method="POST" action="/ajout-exercice">
    @csrf

    <ul>
        <!-- Nom de l'exercice -->
        <li class="full-width">
            <label for="nom_exercice" class="required">Nom de l'exercice</label>
            <input
                type="text"
                id="nom_exercice"
                name="nom_exercice"
                placeholder="Ex: Crawl technique 400m"
                value="{{ old('nom_exercice') }}"
                required>
        </li>

        <!-- Durée -->
        <li>
            <label for="duree">Durée (minutes)</label>
            <input
                type="number"
                id="duree"
                name="duree"
                min="1"
                max="300"
                placeholder="30"
                value="{{ old('duree') }}">
            <span class="info-text">Durée estimée de l'exercice</span>
        </li>

        <!-- Type d'exercice -->
        <li class="full-width">
            <label for="type_exercice" class="required">Type d'exercice</label>
            <select id="type_exercice" name="type_exercice" required>
                <option value="" disabled selected>Sélectionnez un type</option>

                <optgroup label="🏊 Technique & Nage">
                    <option value="crawl-technique">Crawl - Technique</option>
                    <option value="dos-technique">Dos - Technique</option>
                    <option value="brasse-technique">Brasse - Technique</option>
                    <option value="papillon-technique">Papillon - Technique</option>
                    <option value="virages">Virages & Coulées</option>
                    <option value="departs">Départs</option>
                </optgroup>

                <optgroup label="💪 Cardio & Endurance">
                    <option value="endurance-aerobic">Endurance aérobie</option>
                    <option value="seuil-lactique">Seuil lactique</option>
                    <option value="vo2max">VO2 Max</option>
                    <option value="sprints">Sprints anaérobies</option>
                    <option value="pyramides">Pyramides</option>
                </optgroup>

                <optgroup label="🏋️ Renforcement musculaire">
                    <option value="muscu-sec">Musculation à sec</option>
                    <option value="elastiques">Travail aux élastiques</option>
                    <option value="palmes">Travail avec palmes</option>
                    <option value="plaquettes">Travail aux plaquettes</option>
                    <option value="pull-buoy">Pull-buoy</option>
                    <option value="gainage">Gainage & Core</option>
                </optgroup>

                <optgroup label="🔥 Spécifique">
                    <option value="hypoxie">Hypoxie</option>
                    <option value="nage-complete">Nage complète</option>
                    <option value="jambes">Battements de jambes</option>
                    <option value="bras">Bras seulement</option>
                    <option value="recuperation">Récupération active</option>
                </optgroup>
            </select>
        </li>

        <!-- Objectifs -->
        <li class="full-width">
            <label for="objectifs">Objectifs de la séance</label>
            <textarea
                id="objectifs"
                name="objectifs"
                placeholder="Décrivez les objectifs de cet exercice (technique, endurance, vitesse...)">{{ old('objectifs') }}</textarea>
            <span class="info-text">Optionnel - Aide à structurer l'entraînement</span>
        </li>

        <!-- Notes -->
        <li class="full-width">
            <label for="notes">Notes & Consignes</label>
            <textarea
                id="notes"
                name="notes"
                placeholder="Notes supplémentaires : matériel nécessaire, consignes spécifiques, variantes possibles...">{{ old('notes') }}</textarea>
            <span class="info-text">Optionnel - Informations complémentaires</span>
        </li>
    </ul>

    <!-- Boutons -->
    <div class="button-group">
        <a href="{{ url()->previous() }}" class="button secondary" style="text-align: center; line-height: 44px; text-decoration: none;">
            Annuler
        </a>
        <button type="submit">Créer l'exercice</button>
    </div>
</form>
</body>
</html>
