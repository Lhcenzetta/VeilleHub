<?php

require "config/db.php";

$sql = "SELECT COUNT(*) FROM apprenants";
$nb_apprenants = $pdo->query($sql)->fetchColumn();
$sqll = "SELECT COUNT(*) FROM sujets";
$nb_sujet = $pdo->query($sqll)->fetchColumn();
$sql2 = "SELECT COUNT(*) FROM  presentations";
$nb_presentatio = $pdo-> query($sql2)->fetchColumn();
$AVG = $pdo->query("SELECT ROUND(AVG(note_sur_20),2) FROM presentations")->fetchColumn();


$AVG_Sujet = $pdo->query(" SELECT sujets.titre, ROUND(AVG(presentations.note_sur_20), 2) AS moyenne FROM sujets LEFT JOIN presentations ON presentations.sujet_id = sujets.id WHERE presentations.note_sur_20 IS NOT NULL GROUP BY sujets.id, sujets.titre ")->fetchAll();
?> 

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques · VeilleHub</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="index.html">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="index.html">Statistiques</a>
            <a href="sujets/index.html">Sujets</a>
            <a href="apprenants/index.html">Apprenants</a>
            <a href="presentations/index.html">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Statistiques</h1>
        <p class="subtitle">Le suivi des veilles de la classe en un coup d'œil.</p>
    </div>
</div>

<!-- Chiffres clés -->
<section class="kpis">
    <div class="kpi">
        <div class="kpi-value">
            <?= $nb_apprenants ?>
        </div>
        <div class="kpi-label">Apprenants</div>
    </div>
    <div class="kpi">
        <div class="kpi-value">
            <?= $nb_sujet ?>
        </div>
        <div class="kpi-label">Sujets de veille</div>
    </div>
    <div class="kpi">
        <div class="kpi-value">
           <?= $nb_presentatio ?>
        </div>
        <div class="kpi-label">Présentations</div>
    </div>
    <div class="kpi">
        <div class="kpi-value">
            <?= $AVG ?>
        </div>
        <div class="kpi-label">Note moyenne / 20</div>
    </div>
</section>

<!-- Statistiques détaillées -->
<div class="grid-2">
    <section class="card">
        <h2>Note moyenne par sujet</h2>
        <ul class="list">
<?php foreach ($AVG_Sujet as $avg_sujet): ?>
    <li>
        <span><?= htmlspecialchars($avg_sujet["titre"]) ?></span>
        <strong><?= $avg_sujet["moyenne"] ?>/20</strong>
    </li>
<?php endforeach; ?>
        </ul>
    </section>

    <section class="card">
        <h2>Top 3 des apprenants</h2>
        <ul class="list">
            <li><span>1. Salma Idrissi</span><strong>17.5</strong></li>
            <li><span>2. Yassine Amrani</span><strong>16.0</strong></li>
            <li><span>3. Hiba Ouali</span><strong>15.5</strong></li>
        </ul>
    </section>

    <section class="card">
        <h2>Présentations par catégorie</h2>
        <ul class="list">
            <li><span>Backend</span><strong>9</strong></li>
            <li><span>Base de données</span><strong>7</strong></li>
            <li><span>Outils</span><strong>5</strong></li>
            <li><span>Frontend</span><strong>4</strong></li>
        </ul>
    </section>

    <section class="card">
        <h2>Sujets jamais présentés</h2>
        <ul class="list">
            <li><span>TypeScript : les bases</span><span class="badge badge-amber">Moyen</span></li>
            <li><span>Accessibilité web</span><span class="badge badge-green">Facile</span></li>
        </ul>
    </section>

    <section class="card">
        <h2>Apprenants sans présentation</h2>
        <ul class="list">
            <li><span>Anas Bennani</span><span class="badge badge-red">0 présentation</span></li>
        </ul>
    </section>
</div>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
