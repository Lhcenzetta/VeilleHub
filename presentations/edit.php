<?php 
require "/Users/lait-zet/Desktop/VeilleHub/config/db.php";
$id = $_GET[('id')] ?? 0;
$id_p = $_GET[('id_p')] ?? 0;
$id_apprenant = $_GET[('id_apprenant')] ?? 0;
$sujet_id = $_GET[('sujet_id')] ?? 0;
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $note_sur_20 = $_POST['note'];
    $feedback = $_POST['feedback'];
    try{
        $sql = 'UPDATE presentations SET note_sur_20 = :note_sur_20 , feedback = :feedback WHERE id = :id_p ';
        $stmt = $pdo->prepare($sql);
        $stmt -> execute([
            'note_sur_20' => $note_sur_20,
            'feedback' => $feedback,
            'id_p' => $id_p
        ]);
        header('Location: index.php?msg=updated');
        exit;
    }
    catch(PDOException $e){
        die("Something goes wrong");
    }
}
try{
    $sql = "SELECT nom_prenom FROM apprenants WHERE id = :id";
    $sql1 = "SELECT titre FROM sujets WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmtt = $pdo ->prepare($sql1);

    $stmt -> execute(['id' => $id_apprenant]);
    $stmtt -> execute(['id' => $sujet_id]);

    $apprenant_concerne = $stmt -> fetch();
    $sujet_concerne = $stmtt -> fetch();
}
catch(PDOException $e ) {
    die("something goes wrong" -> $e -> getMessage()); 
}
$data_presentation = $pdo->query("SELECT date_presentation from presentations where id = $id")->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noter une présentation · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.html">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.html">Statistiques</a>
            <a href="../sujets/index.html">Sujets</a>
            <a href="../apprenants/index.html">Apprenants</a>
            <a href="../presentations/index.html">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Noter une présentation</h1>
        <p class="subtitle">Saisir la note sur 20 et un feedback pour l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.html">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<!-- <div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <li>La note doit être un nombre entre 0 et 20.</li>
    </ul>
</div> -->

<!-- Formulaire -->
<section class="card">
    <form class="form" method="POST" action="edit.php?id_p=<?=$id?>" novalidate>
        <input type="hidden" name="id" value="2">

        <div class="form-row">
            <div>
                <label>Apprenant</label>
                <div class="readonly"><?= $apprenant_concerne['nom_prenom']?></div>
            </div>
            <div>
                <label>Sujet</label>
                <div class="readonly"><?=$sujet_concerne['titre']?></div>
            </div>
        </div>

        <div>
            <label>Date</label>
            <div class="readonly"><?= $data_presentation['date_presentation']?></div>
        </div>

        <div>
            <label for="note">Note <span class="hint">(sur 20)</span></label>
            <input type="number" id="note" name="note" value="" min="0" max="20" step="0.5" placeholder="Ex. 15.5">
        </div>

        <div>
            <label for="feedback">Feedback</label>
            <textarea id="feedback" name="feedback" placeholder="Points forts, points à améliorer…"></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer la note</button>
            <a class="btn btn-light" href="../presentations/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
