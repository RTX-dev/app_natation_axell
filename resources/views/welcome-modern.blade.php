<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DeepBlue - Gestion d'Entraînement Natation</title>
    <meta name="description" content="Plateforme de gestion d'entraînement pour nageurs et coachs professionnels.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50 text-deepblue font-sans">

    <!-- Navigation -->
    <nav class="bg-white shadow-sm fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0 flex items-center">
                    <span class="text-2xl font-bold text-deepblue">DeepBlue</span>
                </div>
                <div class="hidden sm:flex sm:items-center sm:space-x-6">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-gray-600 hover:text-deepblue transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-600 hover:text-deepblue transition">Connexion</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-4 py-2 bg-deepblue text-white text-sm font-semibold rounded-lg hover:bg-opacity-90 transition shadow-md">S'inscrire</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative bg-gradient-to-br from-deepblue to-deepblueLight pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight mb-6">
                Optimisez vos <span class="text-deepbeige">performances aquatiques</span>
            </h1>
            <p class="mt-4 text-xl text-blue-100 max-w-2xl mx-auto mb-10">
                La solution complète pour les coachs et nageurs. Planifiez, analysez et progressez avec des outils conçus pour l'excellence.
            </p>
            <div class="flex justify-center gap-4">
                <a href="{{ route('register') }}" class="px-8 py-3 bg-deepbeige text-deepblue font-bold rounded-full shadow-lg hover:bg-white hover:scale-105 transition transform duration-200">
                    Commencer maintenant
                </a>
                <a href="#features" class="px-8 py-3 border-2 border-white text-white font-bold rounded-full hover:bg-white hover:text-deepblue transition duration-200">
                    En savoir plus
                </a>
            </div>
        </div>

        <!-- Decorative background elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-0 opacity-10">
            <svg class="absolute top-0 left-0 transform -translate-x-1/2 -translate-y-1/2" width="800" height="800" fill="none" viewBox="0 0 200 200">
                <defs>
                    <pattern id="grid-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M0 40L40 0H20L0 20M40 40V20L20 40" stroke="currentColor" stroke-width="2"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid-pattern)"/>
            </svg>
        </div>
    </header>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-deepblue mb-4">Tout ce dont vous avez besoin</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Une suite d'outils puissants pour gérer chaque aspect de l'entraînement de natation.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Feature 1 -->
                <div class="bg-gray-50 rounded-2xl p-8 shadow-sm hover:shadow-xl transition duration-300 border border-gray-100">
                    <div class="w-14 h-14 bg-deepblueLight/20 rounded-xl flex items-center justify-center mb-6 text-3xl">
                        📊
                    </div>
                    <h3 class="text-xl font-bold text-deepblue mb-3">Gestion des Programmes</h3>
                    <p class="text-gray-600 mb-4">Créez des entraînements sur mesure. Organisez par type de nage, distance et intensité.</p>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li class="flex items-center"><span class="text-deepcoral mr-2">✓</span> Création intuitive</li>
                        <li class="flex items-center"><span class="text-deepcoral mr-2">✓</span> Bibliothèque d'exercices</li>
                    </ul>
                </div>

                <!-- Feature 2 -->
                <div class="bg-gray-50 rounded-2xl p-8 shadow-sm hover:shadow-xl transition duration-300 border border-gray-100">
                    <div class="w-14 h-14 bg-deepcoral/20 rounded-xl flex items-center justify-center mb-6 text-3xl">
                        👥
                    </div>
                    <h3 class="text-xl font-bold text-deepblue mb-3">Coach & Sportif</h3>
                    <p class="text-gray-600 mb-4">Facilitez la communication et le suivi. Une relation connectée pour de meilleurs résultats.</p>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li class="flex items-center"><span class="text-deepcoral mr-2">✓</span> Assignation facile</li>
                        <li class="flex items-center"><span class="text-deepcoral mr-2">✓</span> Feedback direct</li>
                    </ul>
                </div>

                <!-- Feature 3 -->
                <div class="bg-gray-50 rounded-2xl p-8 shadow-sm hover:shadow-xl transition duration-300 border border-gray-100">
                    <div class="w-14 h-14 bg-deepbeige/50 rounded-xl flex items-center justify-center mb-6 text-3xl">
                        📈
                    </div>
                    <h3 class="text-xl font-bold text-deepblue mb-3">Suivi de Performance</h3>
                    <p class="text-gray-600 mb-4">Visualisez les progrès grâce à des statistiques détaillées et des historiques complets.</p>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li class="flex items-center"><span class="text-deepcoral mr-2">✓</span> Graphiques d'évolution</li>
                        <li class="flex items-center"><span class="text-deepcoral mr-2">✓</span> Historique des séances</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-deepblue text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center">
            <div class="mb-6 md:mb-0">
                <span class="text-2xl font-bold">DeepBlue</span>
                <p class="text-blue-200 text-sm mt-2">L'excellence aquatique à portée de main.</p>
            </div>
            <div class="flex space-x-6 text-sm text-blue-200">
                <a href="#" class="hover:text-white transition">À propos</a>
                <a href="#" class="hover:text-white transition">Contact</a>
                <a href="#" class="hover:text-white transition">Confidentialité</a>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 pt-8 border-t border-blue-800 text-center text-sm text-blue-300">
            &copy; {{ date('Y') }} DeepBlue. Tous droits réservés.
        </div>
    </footer>

</body>
</html>
