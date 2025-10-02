<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Formulaire d'addresse">
    <link rel="stylesheet" href="{{ asset('css/form.css') }}">
    <title>Ajout d'addresse</title>
    <title>Formulaire d'addresse</title>
</head>

<body>
    <h1>FORMULAIRE D'ADDRESSE</h1>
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
    @endif
    <form method="POST" action="/ajout-addresse">
        <ul>@csrf
            <li>
                <label for="numero">Numéros de rue : </label>
                <input type="text" id="numero" name="numero_de_rue">
            </li>
            <li>
                <label for="nom_de_voie">Nom de voie : </label>
                <input type="text" name="nom_de_voie" id="nom_de_voie">
            </li>
            <li>
                <label for="complement">Complément d'adresse : </label>
                <input type="text" name="complement_adresse" id="complement">
            </li>
            <li>
                <label for="code_postal">Code postal : </label>
                <input type="text" name="code_postal" id="code_postal">
            </li>
            <li>
                <label for="commune">Commune : </label>
                <input type="text" name="commune" id="commune">
            </li>
        </ul>
        <button type="submit">Ajouter</button>
    </form>

</body>

</html>
