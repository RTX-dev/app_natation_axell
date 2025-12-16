<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard de suivi sportif personnel">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>SportTracker - Dashboard</title>
</head>
<div class="hero-header">
    <h1>SwimTracker</h1>
    <p class="subtitle">Plongez dans vos performances</p>
    <p class="tagline">Votre compagnon de natation intelligent</p>
</div>

<!-- CTA Button -->
<div class="cta-container">
    <a href="register" class="cta-button">Se connecter</a>
</div>

<main>
    <!-- Welcome Block -->
    <div class="bloc">
        <h2>Bienvenue sur SwimTracker</h2>
        <p>Votre tableau de bord personnel pour suivre vos performances en natation. Analysez vos séances, suivez votre progression et atteignez vos objectifs aquatiques.</p>
    </div>

    <!-- Features Grid -->
    <div class="features-grid">
        <div class="feature-card">
            <span class="feature-icon">📊</span>
            <h3>Suivi des Séances</h3>
            <p>Enregistrez chaque longueur, chronométrez vos temps et analysez vos performances en temps réel.</p>
            <ul class="feature-list">
                <li>Chronomètre intégré</li>
                <li>Compteur de longueurs</li>
                <li>Calcul automatique des distances</li>
            </ul>
        </div>

        <div class="feature-card">
            <span class="feature-icon">📈</span>
            <h3>Analyse de Progression</h3>
            <p>Visualisez votre évolution avec des graphiques détaillés et des statistiques personnalisées.</p>
            <ul class="feature-list">
                <li>Graphiques de performance</li>
                <li>Historique complet</li>
                <li>Comparaison des séances</li>
            </ul>
        </div>

        <div class="feature-card">
            <span class="feature-icon">🎯</span>
            <h3>Objectifs Personnalisés</h3>
            <p>Définissez vos objectifs et recevez des recommandations adaptées à votre niveau.</p>
            <ul class="feature-list">
                <li>Plans d'entraînement</li>
                <li>Suivi des objectifs</li>
                <li>Motivation quotidienne</li>
            </ul>
        </div>
    </div>
</main>


</body>
</html>