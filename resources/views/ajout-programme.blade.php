<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Création de Programme</title>
    <link rel="stylesheet" href="{{ asset('css/form-programme.css') }}">
</head>

<body>
    <h1>🏊 CRÉATION DE PROGRAMME</h1>

    @if (session('success'))
        <div class="alerte">
            Les données ont bien été enregistrées !
        </div>
    @endif
    @if (session('error'))
        <div class="alerte">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alerte">
            Il y a des erreurs dans le formulaire :
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action='/ajout-programme' method="POST">
        @csrf
        <ul>
            <li class="full-width">
                <label for="titre">Nom du programme :</label>
                <input type="text" id="titre" name="titre"required>
            </li>
            <li>
                <label for="date_debut">Date de début :</label>
                <input type="date" id="date_debut" name="date_debut" value="{{ old('date_debut') }}" required>
            </li>
            <li>
                <label for="date_fin">Date de fin :</label>
                <input type="date" id="date_fin" name="date_fin" value="{{ old('date_fin') }}" required>
            </li>

            <button type="button" id="ajouter-exercice"> Ajouter un exercice</button>
            <button type="submit">Créer le programme</button>
        </ul>
    </form>
</body>
<script>
    document.getElementById('ajouter-exercice').addEventListener('click', function() {
        // Créer un conteneur pour le select et le bouton supprimer
        const container = document.createElement('li');
        container.className = 'exercice-item';

        // Créer le select
        const select = document.createElement('select');
        select.name = 'exercice[]';
        select.innerHTML = `
    @foreach ($exercice as $exercice)
        <option value="{{ $exercice->id }}">{{ $exercice->nom_exercice }}</option>
    @endforeach`;
        // Créer le bouton supprimer
        const btnSupprimer = document.createElement('button');
        btnSupprimer.type = 'button';
        btnSupprimer.className = 'btn-supprimer';
        btnSupprimer.textContent = '✕ Supprimer';

        // Ajouter l'événement de suppression
        btnSupprimer.addEventListener('click', function() {
            container.remove();
        });
        // Assembler le tout
        container.appendChild(select);
        container.appendChild(btnSupprimer);
        document.querySelector('ul').appendChild(container);
    });
</script>

</html>
