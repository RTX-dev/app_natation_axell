<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/form-programme.css') }}">
    <title> ajout un user</title>
</head>

<body>
    <h1>{{ isset($user) ? 'Modifier' : 'Ajouter' }} un user</h1>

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

    <form method="POST" action="{{ isset($user) ? '/modifier-user' : '/ajout-user' }}">
        @csrf

        @if (isset($user))
            <input type="hidden" name="user_id" value="{{ $user->id }}">
        @endif

        <ul>
            <li>
                <label for="nom">Nom de l'user</label>
                <input id="nom" type="text" name="nom" value="{{ old('nom', $user->nom ?? '') }}" />
            </li>
            <li>
                <label for="prenom">prenom de l'user</label>
                <input id="prenom" type="text" name="prenom"
                    value="{{ old('prenom', $user->prenom ?? '') }}"
                    value="{{ old('prenom', $user->prenom ?? '') }}" />
            </li>
            <li>
                <label for="email">Email de l'user</label>
                <input id="email" type="email" name="email"
                    value="{{ old('email', $user->email ?? '') }}" />
            </li>
            <li>
                <label for="numero_de_telephone">Age de l'user</label>
                <input id="numero_de_telephone" type="number" name="numero_de_telephone"
                    value="{{ old('numero_de_telephone', $user->numero_de_telephone ?? '') }}" />
            </li>

        </ul>


        <h2>Programmes</h2>
        <!-- Liste qui contiendra les li des exercices (existants + ajoutés dynamiquement) -->
        <ul id="liste-programmes">
            @if (isset($user->programmes))
                @foreach ($user->programme as $userProgramme)
                    <li class="exercice-item">
                        <select name="programmes[]">
                            @foreach ($programmes as $programme)
                                <option value="{{ $programme->id }}"
                                    {{ $programme->id == $userProgramme->id ? 'selected' : '' }}>
                                    {{ $programme->titre }}
                                </option>
                            @endforeach
                        </select>
                        <button type="button" class="btn-supprimer">✕ Supprimer</button>
                    </li>
                @endforeach
            @endif
        </ul>
        <button id="ajouter-exercice" type="button">Programme +</button>
        <input type="submit" value="Valider" name="submit">
    </form>

    <!-- Template clonable côté JS pour ajouter un nouvel exercice proprement -->
    <template id="programme-template">
        <li class="programme-item">
            <select name="programmes[]">
                @foreach ($programmes as $programme)
                    <option value="{{ $programme->id }}">{{ $programme->titre }}</option>
                @endforeach
            </select>
            <button type="button" class="btn-supprimer">✕ Supprimer</button>
        </li>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ul = document.getElementById('liste-programmes');
            const btnAjouter = document.getElementById('ajouter-programme');
            const template = document.getElementById('programme-template');

            // Ajout : on clone le template et on l'ajoute à la liste
            btnAjouter.addEventListener('click', function() {
                const clone = document.importNode(template.content, true);
                ul.appendChild(clone);

                // focus sur le select ajouté (facultatif)
                const lastSelect = ul.querySelector('li.programme-item:last-of-type select');
                if (lastSelect) lastSelect.focus();
            });

            // Suppression : event delegation pour gérer existants + ajoutés
            ul.addEventListener('click', function(event) {
                if (event.target && event.target.matches('.btn-supprimer')) {
                    const li = event.target.closest('li.programme-item');
                    if (li) li.remove();
                }
            });
        });
    </script>
</body>

</html>
