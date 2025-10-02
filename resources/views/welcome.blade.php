<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard de suivi sportif personnel">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>SportTracker - Dashboard</title>
</head>
<body>
    <header>
        <nav>
            <div class="logo">SportTracker</div>
            <ul class="nav-links">
                <li><a href="#dashboard">Dashboard</a></li>
                <li><a href="#activities">Activités</a></li>
                <li><a href="#stats">Statistiques</a></li>
                <li><a href="#profile">Profil</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <h1>Votre Performance Sportive</h1>
        <p>Suivez vos progrès, analysez vos performances et atteignez vos objectifs</p>
    </section>

    <main class="dashboard">
        <!-- Statistiques principales -->
        <div class="stats-grid">
            <div class="stat-card calories">
                <span class="stat-icon">🔥</span>
                <div class="stat-value">2,847</div>
                <div class="stat-label">Calories brûlées</div>
            </div>
            <div class="stat-card distance">
                <span class="stat-icon">📏</span>
                <div class="stat-value">42.3</div>
                <div class="stat-label">Kilomètres</div>
            </div>
            <div class="stat-card time">
                <span class="stat-icon">⏱️</span>
                <div class="stat-value">3h 25m</div>
                <div class="stat-label">Temps d'activité</div>
            </div>
            <div class="stat-card heart">
                <span class="stat-icon">💓</span>
                <div class="stat-value">142</div>
                <div class="stat-label">BPM moyen</div>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="charts-section">
            <div class="chart-card">
                <h3 class="chart-title">Performance hebdomadaire</h3>
                <div class="fake-chart">
                    📊 Graphique des performances<br>
                    <small>Intégration future avec Chart.js</small>
                </div>
            </div>
            <div class="chart-card">
                <h3 class="chart-title">Objectifs</h3>
                <div class="fake-chart">
                    🎯 Suivi des objectifs<br>
                    <small>Progression quotidienne</small>
                </div>
            </div>
        </div>

        <!-- Liste des activités récentes -->
        <div class="activities-section">
            <h3 class="activities-title">
                🏃‍♂️ Activités récentes
            </h3>
            <div class="activity-item">
                <div class="activity-info">
                    <h4>Course à pied matinale</h4>
                    <p>Il y a 2 heures • Parc de la ville</p>
                </div>
                <div class="activity-stats">
                    <div><span class="value">8.2</span> <span class="unit">km</span></div>
                    <div><span class="value">645</span> <span class="unit">cal</span></div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-info">
                    <h4>Séance de musculation</h4>
                    <p>Hier • Salle de sport</p>
                </div>
                <div class="activity-stats">
                    <div><span class="value">1h 15m</span></div>
                    <div><span class="value">420</span> <span class="unit">cal</span></div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-info">
                    <h4>Vélo urbain</h4>
                    <p>Il y a 2 jours • Centre-ville</p>
                </div>
                <div class="activity-stats">
                    <div><span class="value">15.7</span> <span class="unit">km</span></div>
                    <div><span class="value">380</span> <span class="unit">cal</span></div>
                </div>
            </div>
        </div>

        <div style="text-align: center;">
            <a href="ajout-addresse" class="cta-button">Ajouter une adresse</a>
            <a href="ajout-programme" class="cta-button">Ajouter un programme</a>
        </div>
    </main>
</body>
</html>