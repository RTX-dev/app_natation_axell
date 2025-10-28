<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/form-programme.css') }}">
    <title> ajout un utilisateur</title>
</head>

<body>
    <h1>{{ isset($utilisateur) ? 'Modifier' : 'Ajouter' }} un utilisateur</h1>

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

    <form method="POST" action="{{ isset($utilisateur) ? '/modifier-utilisateur' : '/ajout-utilisateur' }}">
        @csrf

        @if (isset($utilisateur))
            <input type="hidden" name="utilisateur_id" value="{{ $utilisateur->id }}">
        @endif

        <ul>
            <li>
                <label for="nom">Nom de l'utilisateur</label>
                <input id="nom" type="text" name="nom" value="{{ old('nom', $utilisateur->nom ?? '') }}" />
            </li>
            <li>
                <label for="prenom">prenom de l'utilisateur</label>
                <input id="prenom" type="text" name="prenom"
                    value="{{ old('prenom', $utilisateur->prenom ?? '') }}"
                    value="{{ old('prenom', $utilisateur->prenom ?? '') }}" />
            </li>
            <li>
                <label for="email">Email de l'utilisateur</label>
                <input id="email" type="email" name="email"
                    value="{{ old('email', $utilisateur->email ?? '') }}" />
            </li>
            <li>
                <label for="numero_de_telephone">Age de l'utilisateur</label>
                <input id="numero_de_telephone" type="number" name="numero_de_telephone"
                    value="{{ old('numero_de_telephone', $utilisateur->numero_de_telephone ?? '') }}" />
            </li>

        </ul>


        <h2>Programmes</h2>
        <!-- Liste qui contiendra les li des exercices (existants + ajoutés dynamiquement) -->
        <ul id="liste-programmes">
            @if (isset($utilisateur->programmes))
                @foreach ($utilisateur->programme as $utilisateurProgramme)
                    <li class="exercice-item">
                        <select name="programmes[]">
                            @foreach ($programmes as $programme)
                                <option value="{{ $programme->id }}"
                                    {{ $programme->id == $utilisateurProgramme->id ? 'selected' : '' }}>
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
