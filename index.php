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
$Top_3 = $pdo->query("SELECT apprenants.nom_prenom , presentations.note_sur_20 FROM apprenants  JOIN presentations ON presentations.apprenant_id = apprenants.id ORDER BY presentations.note_sur_20 DESC LIMIT 3")->fetchAll();
$categorie = $pdo->query("select categorie , COUNT(categorie) as total_cat FROM sujets GROUP BY categorie")->fetchAll();

// Sujets jamais présentés
$sujet_not_presenter = $pdo-> query("SELECT titre, difficulte FROM sujets
LEFT JOIN presentations ON presentations.sujet_id= sujets.id
WHERE presentations.sujet_id IS NULL")->fetchAll();

$apprenants = $pdo-> query("SELECT nom_prenom FROM apprenants
LEFT JOIN presentations ON presentations.apprenant_id = apprenants.id 
WHERE presentations.apprenant_id IS NULL")->fetchAll();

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
            <?php foreach($Top_3 as $top_3): ?> 
            <li><span><?=$top_3["nom_prenom"]?></span><strong><?= $top_3["note_sur_20"]?></strong></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="card">
        <h2>Présentations par catégorie</h2>
        <ul class="list">
            <?php foreach($categorie as $categori):?>
                <li><span><?=$categori["categorie"] ?></span><strong><?=$categori["total_cat"] ?></strong></li>
            <?php endforeach;?>
        </ul>
    </section>

       <section class="card">
        <h2>Sujets jamais présentés</h2>
        <ul class="list">
            <?php foreach($sujet_not_presenter as $sujet):?>
            <?php
            switch ($sujet["difficulte"]) {
                case 1:
                    $difficulte = "Facile";
                    $class = "badge-green";
                    break;

                case 2:
                    $difficulte = "Moyenne";
                    $class = "badge-amber";
                    break;

                case 3:
                    $difficulte = "Difficile";
                    $class = "badge-red";
                    break;

            }
              ?>

        <li>
            <span><?= htmlspecialchars($sujet["titre"]) ?></span>

            <span class="badge <?= $class ?>">
                <?= $difficulte ?>
            </span>
        </li>
            <!-- <li><span>Accessibilité web</span><span class="badge badge-green">Facile</span></li> -->
            <?php endforeach;?>
        </ul>
    </section>

 <section class="card">
        <h2>Apprenants sans présentation</h2>
        <ul class="list">
            <?php foreach($apprenants as $apprenant):?>
            <li><span><?=htmlspecialchars($apprenant["nom_prenom"]) ?></span><span class="badge badge-red">0 présentation</span></li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
