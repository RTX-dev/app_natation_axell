<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Page d'acceuille de la nation pour summo">
    <link rel="stylesheet" href="../css/app.css">
    <title>Nation Home</title>
</head>
<body>
    <h1>Page d'accueil</h1>

    @if($Utilisateurs->count() > 0)
        <h2>Liste des utilisateurs :</h2>
        <ul>
            @foreach($Utilisateurs as $user)
                <li>
                    <strong>{{ $user->nom }} {{ $user->prenom }}</strong>
                    - {{ $user->email }}
                    - Rôle ID: {{ $user->role_id }}
                </li>
            @endforeach
        </ul>
    @else
        <p>Aucun utilisateur trouvé</p>
    @endif
</body>
</html>