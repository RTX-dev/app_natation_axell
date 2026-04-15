<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mentions légales & Confidentialité — DeepBlue</title>
    <meta name="description" content="Mentions légales et politique de confidentialité de la plateforme DeepBlue.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500&family=DM+Serif+Display&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-light text-navy font-sans">

    <!-- Navigation -->
    <nav class="bg-navy fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="{{ url('/') }}" class="text-2xl font-medium text-white hover:text-taupe transition-colors duration-150">
                    DeepBlue
                </a>
                <div class="hidden sm:flex sm:items-center sm:space-x-6">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-taupe hover:text-white transition-colors duration-150">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-taupe hover:text-white transition-colors duration-150">Connexion</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 bg-coral text-white text-sm font-medium rounded-lg hover:bg-opacity-90 transition-colors duration-150">S'inscrire</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <header class="bg-navy pt-32 pb-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-coral text-sm font-medium mb-3 tracking-wide uppercase">Légal</p>
            <h1 class="font-display text-3xl sm:text-4xl text-white mb-4">
                Mentions légales & Confidentialité
            </h1>
            <p class="text-taupe text-sm">Dernière mise à jour : {{ date('d/m/Y') }}</p>
        </div>
    </header>

    <!-- Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-12">

        <!-- 1. Éditeur du site -->
        <section>
            <h2 class="text-lg font-medium text-navy mb-4 pb-2 border-b border-taupe/20">1. Éditeur du site</h2>
            <div class="space-y-2 text-taupe text-sm leading-relaxed">
                <p><span class="text-navy font-medium">Nom de l'application :</span> DeepBlue</p>
                <p><span class="text-navy font-medium">Nature :</span> Application web de gestion d'entraînement de natation</p>
                <p><span class="text-navy font-medium">Responsable de publication :</span> Axel Leroy</p>
                <p><span class="text-navy font-medium">Contact :</span> <a href="mailto:axelleroy55@gmail.com" class="text-coral hover:underline">axelleroy55@gmail.com</a></p>
            </div>
        </section>

        <!-- 2. Hébergement -->
        <section>
            <h2 class="text-lg font-medium text-navy mb-4 pb-2 border-b border-taupe/20">2. Hébergement</h2>
            <p class="text-taupe text-sm leading-relaxed">
                Ce site est hébergé localement dans le cadre d'un projet étudiant. En cas de mise en production,
                les informations relatives à l'hébergeur seront ajoutées ici conformément à la loi française
                n° 2004-575 du 21 juin 2004 pour la confiance dans l'économie numérique (LCEN).
            </p>
        </section>

        <!-- 3. Propriété intellectuelle -->
        <section>
            <h2 class="text-lg font-medium text-navy mb-4 pb-2 border-b border-taupe/20">3. Propriété intellectuelle</h2>
            <p class="text-taupe text-sm leading-relaxed">
                L'ensemble du contenu de cette application — textes, graphismes, code source, structure et organisation —
                est la propriété exclusive de son auteur. Toute reproduction, représentation, modification ou exploitation
                totale ou partielle du site, par quelque procédé que ce soit, sans autorisation expresse et préalable,
                est strictement interdite et constituerait une contrefaçon sanctionnée par les articles L.335-2
                et suivants du Code de la propriété intellectuelle.
            </p>
        </section>

        <!-- 4. Données personnelles -->
        <section>
            <h2 class="text-lg font-medium text-navy mb-4 pb-2 border-b border-taupe/20">4. Protection des données personnelles (RGPD)</h2>

            <div class="space-y-6">
                <div>
                    <h3 class="text-sm font-medium text-navy mb-2">4.1 Données collectées</h3>
                    <p class="text-taupe text-sm leading-relaxed mb-3">Dans le cadre de l'utilisation de DeepBlue, les données personnelles suivantes peuvent être collectées :</p>
                    <ul class="space-y-1 text-sm text-taupe">
                        <li class="flex items-start"><span class="text-coral mr-2 mt-0.5">•</span> Nom et prénom</li>
                        <li class="flex items-start"><span class="text-coral mr-2 mt-0.5">•</span> Adresse e-mail</li>
                        <li class="flex items-start"><span class="text-coral mr-2 mt-0.5">•</span> Numéro de téléphone (optionnel)</li>
                        <li class="flex items-start"><span class="text-coral mr-2 mt-0.5">•</span> Adresse postale (optionnelle)</li>
                        <li class="flex items-start"><span class="text-coral mr-2 mt-0.5">•</span> Données d'entraînement (programmes, exercices, performances)</li>
                        <li class="flex items-start"><span class="text-coral mr-2 mt-0.5">•</span> Logs de connexion (date, heure, adresse IP)</li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-navy mb-2">4.2 Finalités du traitement</h3>
                    <p class="text-taupe text-sm leading-relaxed">Les données collectées sont utilisées exclusivement pour :</p>
                    <ul class="mt-2 space-y-1 text-sm text-taupe">
                        <li class="flex items-start"><span class="text-coral mr-2 mt-0.5">•</span> La gestion des comptes utilisateurs (coachs et sportifs)</li>
                        <li class="flex items-start"><span class="text-coral mr-2 mt-0.5">•</span> La mise en relation coach / sportif</li>
                        <li class="flex items-start"><span class="text-coral mr-2 mt-0.5">•</span> Le suivi et la gestion des programmes d'entraînement</li>
                        <li class="flex items-start"><span class="text-coral mr-2 mt-0.5">•</span> La sécurité et la traçabilité des connexions</li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-navy mb-2">4.3 Base légale</h3>
                    <p class="text-taupe text-sm leading-relaxed">
                        Le traitement de vos données repose sur votre consentement explicite lors de la création de
                        votre compte (article 6.1.a du RGPD) et sur l'exécution du contrat de service
                        (article 6.1.b du RGPD).
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-navy mb-2">4.4 Conservation des données</h3>
                    <p class="text-taupe text-sm leading-relaxed">
                        Vos données sont conservées pendant toute la durée de votre utilisation de la plateforme.
                        En cas de suppression de votre compte, vos données personnelles sont effacées dans un délai de
                        30 jours, sauf obligation légale de conservation contraire.
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-navy mb-2">4.5 Vos droits</h3>
                    <p class="text-taupe text-sm leading-relaxed mb-3">
                        Conformément au RGPD et à la loi Informatique et Libertés, vous disposez des droits suivants :
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="bg-white border border-taupe/20 rounded-lg p-4">
                            <p class="text-sm font-medium text-navy mb-1">Droit d'accès</p>
                            <p class="text-xs text-taupe">Obtenir une copie de vos données personnelles.</p>
                        </div>
                        <div class="bg-white border border-taupe/20 rounded-lg p-4">
                            <p class="text-sm font-medium text-navy mb-1">Droit de rectification</p>
                            <p class="text-xs text-taupe">Corriger des données inexactes ou incomplètes.</p>
                        </div>
                        <div class="bg-white border border-taupe/20 rounded-lg p-4">
                            <p class="text-sm font-medium text-navy mb-1">Droit à l'effacement</p>
                            <p class="text-xs text-taupe">Demander la suppression de vos données.</p>
                        </div>
                        <div class="bg-white border border-taupe/20 rounded-lg p-4">
                            <p class="text-sm font-medium text-navy mb-1">Droit d'opposition</p>
                            <p class="text-xs text-taupe">S'opposer au traitement de vos données.</p>
                        </div>
                        <div class="bg-white border border-taupe/20 rounded-lg p-4">
                            <p class="text-sm font-medium text-navy mb-1">Droit à la portabilité</p>
                            <p class="text-xs text-taupe">Recevoir vos données dans un format structuré.</p>
                        </div>
                        <div class="bg-white border border-taupe/20 rounded-lg p-4">
                            <p class="text-sm font-medium text-navy mb-1">Droit à la limitation</p>
                            <p class="text-xs text-taupe">Restreindre le traitement de vos données.</p>
                        </div>
                    </div>
                    <p class="text-taupe text-sm mt-4">
                        Pour exercer ces droits, contactez-nous à :
                        <a href="mailto:axelleroy55@gmail.com" class="text-coral hover:underline">axelleroy55@gmail.com</a>.
                        Vous pouvez également introduire une réclamation auprès de la
                        <a href="https://www.cnil.fr" target="_blank" rel="noopener noreferrer" class="text-coral hover:underline">CNIL</a>.
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-navy mb-2">4.6 Partage des données</h3>
                    <p class="text-taupe text-sm leading-relaxed">
                        Vos données personnelles ne sont en aucun cas vendues, louées ou cédées à des tiers.
                        Dans le cadre de l'application, un coach peut accéder aux données d'entraînement des sportifs
                        qui lui sont assignés. Cet accès est limité aux informations strictement nécessaires au suivi sportif.
                    </p>
                </div>
            </div>
        </section>

        <!-- 5. Sécurité -->
        <section>
            <h2 class="text-lg font-medium text-navy mb-4 pb-2 border-b border-taupe/20">5. Sécurité</h2>
            <p class="text-taupe text-sm leading-relaxed">
                DeepBlue met en œuvre des mesures techniques et organisationnelles appropriées pour protéger
                vos données contre tout accès non autorisé, perte ou divulgation. Les mots de passe sont
                stockés sous forme hachée (bcrypt) et ne sont jamais accessibles en clair.
                Les connexions sont tracées à des fins de sécurité.
            </p>
        </section>

        <!-- 6. Cookies -->
        <section>
            <h2 class="text-lg font-medium text-navy mb-4 pb-2 border-b border-taupe/20">6. Cookies</h2>
            <p class="text-taupe text-sm leading-relaxed mb-3">
                DeepBlue utilise uniquement des cookies strictement nécessaires au bon fonctionnement de l'application :
            </p>
            <div class="overflow-x-auto">
                <table class="w-full text-sm border-collapse">
                    <thead>
                        <tr class="bg-navy/5">
                            <th class="text-left text-navy font-medium px-4 py-3 rounded-tl-lg">Cookie</th>
                            <th class="text-left text-navy font-medium px-4 py-3">Finalité</th>
                            <th class="text-left text-navy font-medium px-4 py-3 rounded-tr-lg">Durée</th>
                        </tr>
                    </thead>
                    <tbody class="text-taupe">
                        <tr class="border-b border-taupe/10">
                            <td class="px-4 py-3 font-mono text-xs">laravel_session</td>
                            <td class="px-4 py-3">Maintien de la session utilisateur</td>
                            <td class="px-4 py-3">Session</td>
                        </tr>
                        <tr class="border-b border-taupe/10">
                            <td class="px-4 py-3 font-mono text-xs">XSRF-TOKEN</td>
                            <td class="px-4 py-3">Protection contre les attaques CSRF</td>
                            <td class="px-4 py-3">Session</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs">remember_web_*</td>
                            <td class="px-4 py-3">Fonctionnalité "rester connecté"</td>
                            <td class="px-4 py-3">400 jours</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="text-taupe text-xs mt-3">
                Aucun cookie de traçage publicitaire ou analytique tiers n'est utilisé.
            </p>
        </section>

        <!-- 7. Responsabilité -->
        <section>
            <h2 class="text-lg font-medium text-navy mb-4 pb-2 border-b border-taupe/20">7. Limitation de responsabilité</h2>
            <p class="text-taupe text-sm leading-relaxed">
                DeepBlue est une application développée dans un cadre pédagogique. L'éditeur ne saurait être
                tenu responsable des dommages directs ou indirects résultant de l'utilisation ou de
                l'impossibilité d'utiliser l'application, ni des erreurs ou omissions dans le contenu.
                L'application est fournie "en l'état" sans garantie de disponibilité continue.
            </p>
        </section>

        <!-- 8. Droit applicable -->
        <section>
            <h2 class="text-lg font-medium text-navy mb-4 pb-2 border-b border-taupe/20">8. Droit applicable</h2>
            <p class="text-taupe text-sm leading-relaxed">
                Les présentes mentions légales sont soumises au droit français. En cas de litige,
                les tribunaux français seront seuls compétents.
            </p>
        </section>

        <!-- Back -->
        <div class="pt-4">
            <a href="{{ url('/') }}" class="inline-flex items-center text-sm text-taupe hover:text-navy transition-colors duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Retour à l'accueil
            </a>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-navy text-white py-12 mt-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center">
            <div class="mb-6 md:mb-0">
                <span class="text-2xl font-medium">DeepBlue</span>
                <p class="text-taupe text-sm mt-2">L'excellence aquatique à portée de main.</p>
            </div>
            <div class="flex space-x-6 text-sm text-taupe">
                <a href="{{ url('/') }}" class="hover:text-white transition-colors duration-150">Accueil</a>
                <a href="{{ url('/confidentialite') }}" class="text-white">Confidentialité</a>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 pt-8 border-t border-taupe/20 text-center text-sm text-taupe">
            &copy; {{ date('Y') }} DeepBlue. Tous droits réservés.
        </div>
    </footer>

</body>
</html>
