<?php 
require "/Users/lait-zet/Desktop/VeilleHub/config/db.php";
$errorMessage   = null;
try{
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $stmt = $pdo-> prepare('DELETE FROM presentations WHERE id = :id');
    $stmt ->execute(['id' => $id]);
    $supprime = $stmt -> rowCount();
}
catch(PDOExeption $e){
    $errorMessage = "Some thing go wrong ";
}
try{
    $sql = "SELECT
            p.id,
            p.apprenant_id,
            p.sujet_id,
            p.date_presentation,
            p.note_sur_20,
            p.feedback,
            a.nom_prenom AS apprenant_nom,
            s.titre AS sujet_titre
        FROM presentations p
        JOIN apprenants a ON a.id = p.apprenant_id
        JOIN sujets s ON s.id = p.sujet_id
        ORDER BY p.date_presentation DESC";
    $stmt = $pdo -> prepare($sql);
    $stmt -> execute();
    $presentations = $stmt ->fetchAll();
}
catch(PDOException $e){
    $errorMessage = "Somethig goes wrong ! verfie your stuff";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Présentations · VeilleHub</title>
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
        <h1>Présentations</h1>
        <p class="subtitle">Qui présente quelle veille, quand, et avec quelle note.</p>
    </div>
    <a class="btn" href="../presentations/create.php">+ Planifier une présentation</a>
</div>

<!-- Message de succès -->
<!-- <div class="alert alert-success">La présentation a bien été enregistrée.</div> -->

<!-- Tableau des présentations -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Apprenant</th>
                <th>Sujet</th>
                <th>Note</th>
                <th>Feedback</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($presentations as $presentaion):?>
            <tr>
                <td><?=$presentaion["date_presentation"]?></td>
                <td><?=$presentaion["apprenant_nom"]?></td>
                <td><?=$presentaion["sujet_titre"]?></td>
                <td><span class="badge badge-green"><?=$presentaion["note_sur_20"]?> / 20</span></td>
                <td> <?=$presentaion["feedback"]?> </td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../presentations/edit.php?id=<?= $presentaion['id']?>&id_apprenant=<?= $presentaion['apprenant_id']?>&sujet_id=<?= $presentaion['sujet_id']?>">Noter</a>
                    <form method="post" action="index.php">
                        <input type="hidden" name="id" value= <?= $presentaion["id"]?>>
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach;?>
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
