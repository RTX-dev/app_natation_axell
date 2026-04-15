<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DeepBlue - Gestion d'Entraînement Natation</title>
    <meta name="description" content="Plateforme de gestion d'entraînement pour nageurs et coachs professionnels.">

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
                <div class="flex-shrink-0 flex items-center">
                    <span class="text-2xl font-medium text-white">DeepBlue</span>
                </div>
                <div class="hidden sm:flex sm:items-center sm:space-x-6">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-taupe hover:text-white transition-colors duration-150">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-taupe hover:text-white transition-colors duration-150">Connexion</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-4 py-2 bg-coral text-white text-sm font-medium rounded-lg hover:bg-opacity-90 transition-colors duration-150">S'inscrire</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative bg-navy pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl text-white mb-6">
                Optimisez vos <span class="text-coral">performances aquatiques</span>
            </h1>
            <p class="mt-4 text-lg text-taupe max-w-2xl mx-auto mb-10">
                La solution complète pour les coachs et nageurs. Planifiez, analysez et progressez avec des outils conçus pour l'excellence.
            </p>
            <div class="flex justify-center gap-4">
                <a href="{{ route('register') }}" class="px-8 py-3 bg-coral text-white font-medium rounded-lg hover:bg-opacity-90 transition-colors duration-150">
                    Commencer maintenant
                </a>
                <a href="#features" class="px-8 py-3 border border-taupe/50 text-taupe font-medium rounded-lg hover:text-white hover:border-white transition-colors duration-150">
                    En savoir plus
                </a>
            </div>
        </div>
    </header>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-xl font-medium text-navy mb-4">Tout ce dont vous avez besoin</h2>
                <p class="text-taupe max-w-2xl mx-auto">Une suite d'outils puissants pour gérer chaque aspect de l'entraînement de natation.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-light rounded-xl p-8 border border-taupe/30 hover:shadow-ds-md transition-shadow duration-250">
                    <div class="w-12 h-12 bg-navy/10 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-medium text-navy mb-3">Gestion des Programmes</h3>
                    <p class="text-taupe text-sm mb-4 leading-relaxed">Créez des entraînements sur mesure. Organisez par type de nage, distance et intensité.</p>
                    <ul class="space-y-2 text-sm text-taupe">
                        <li class="flex items-center"><span class="text-coral mr-2">✓</span> Création intuitive</li>
                        <li class="flex items-center"><span class="text-coral mr-2">✓</span> Bibliothèque d'exercices</li>
                    </ul>
                </div>

                <!-- Feature 2 -->
                <div class="bg-light rounded-xl p-8 border border-taupe/30 hover:shadow-ds-md transition-shadow duration-250">
                    <div class="w-12 h-12 bg-coral/10 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-coral" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-medium text-navy mb-3">Coach & Sportif</h3>
                    <p class="text-taupe text-sm mb-4 leading-relaxed">Facilitez la communication et le suivi. Une relation connectée pour de meilleurs résultats.</p>
                    <ul class="space-y-2 text-sm text-taupe">
                        <li class="flex items-center"><span class="text-coral mr-2">✓</span> Assignation facile</li>
                        <li class="flex items-center"><span class="text-coral mr-2">✓</span> Feedback direct</li>
                    </ul>
                </div>

                <!-- Feature 3 -->
                <div class="bg-light rounded-xl p-8 border border-taupe/30 hover:shadow-ds-md transition-shadow duration-250">
                    <div class="w-12 h-12 bg-taupe/20 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-medium text-navy mb-3">Suivi de Performance</h3>
                    <p class="text-taupe text-sm mb-4 leading-relaxed">Visualisez les progrès grâce à des statistiques détaillées et des historiques complets.</p>
                    <ul class="space-y-2 text-sm text-taupe">
                        <li class="flex items-center"><span class="text-coral mr-2">✓</span> Graphiques d'évolution</li>
                        <li class="flex items-center"><span class="text-coral mr-2">✓</span> Historique des séances</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-navy text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center">
            <div class="mb-6 md:mb-0">
                <span class="text-2xl font-medium">DeepBlue</span>
                <p class="text-taupe text-sm mt-2">L'excellence aquatique à portée de main.</p>
            </div>
            <div class="flex space-x-6 text-sm text-taupe">
                <a href="#" class="hover:text-white transition-colors duration-150">À propos</a>
                <a href="#" class="hover:text-white transition-colors duration-150">Contact</a>
                <a href="{{ route('confidentialite') }}" class="hover:text-white transition-colors duration-150">Confidentialité</a>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 pt-8 border-t border-taupe/20 text-center text-sm text-taupe">
            &copy; {{ date('Y') }} DeepBlue. Tous droits réservés.
        </div>
    </footer>

</body>
</html>
