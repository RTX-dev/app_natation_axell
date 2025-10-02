<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Formulaire de programme">
    <link rel="stylesheet" href="{{ asset('css/form-exercice.css') }}">
    <title>Document</title>
</head>

<body>
    <h1>🏊 SWIMPRO COACH</h1>
    <div class="alerte">
        @if (session('success'))
            <p>Les données ont bien été enregistré !</p>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <h4>Il y a des erreurs dans le formulaire :</h4>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
    <form method="POST" action="/ajout-exercice">
        <ul>@csrf
            <li class="full-width">
                <label for="nom_programme">Nom de l'exercice :</label>
                <input type="text" id="nom_programme" name="nom_programme" required>
            </li>

            <li>
                <label for="nom_athlete">Nom de l'athlète :</label>
                <input type="text" id="nom_athlete" name="nom_athlete" required>
            </li>

            <li>
                <label for="duree">Durée (minutes) :</label>
                <input type="number" id="duree" name="duree" min="1" max="300">
            </li>

            <li>
                <label for="date_debut">Date de début :</label>
                <input type="date" id="date_debut" name="date_debut" required>
            </li>

            <li>
                <label for="date_fin">Date de fin :</label>
                <input type="date" id="date_fin" name="date_fin" required>
            </li>

            <li class="full-width">
                <label for="type_exercice">Type d'exercice :</label>
                <select id="type_exercice" name="type_exercice" required>
                    <option value="" disabled selected>Sélectionnez un type d'exercice</option>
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
            <li class="full-width">
                <label for="objectifs">Objectifs de la séance :</label>
                <textarea id="objectifs" name="objectifs"
                    placeholder="Ex: Améliorer la technique de respiration en crawl, augmenter la vitesse en sprint..."></textarea>
            </li>
            <li class="full-width">
                <label for="notes">Notes & Consignes :</label>
                <textarea id="notes" name="notes"
                    placeholder="Notes supplémentaires, consignes spécifiques, matériel nécessaire..."></textarea>
            </li>
            <button type="submit">Créer l'entraînement</button>
        </ul>
    </form>
</body>

</html>
