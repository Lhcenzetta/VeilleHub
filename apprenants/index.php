<?php 
require "/Users/lait-zet/Desktop/VeilleHub/config/db.php";

try{
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $stmt = $pdo-> prepare('DELETE FROM apprenants WHERE id = :id');
    $stmt ->execute(['id' => $id]);
    $supprime = $stmt -> rowCount();
}
catch(PDOExeption $e){
    die("Some thing go wrong " , $e ->getMessage());
}

try{
    $sql = ("SELECT * from apprenants");
    $stmt = $pdo -> prepare($sql);
    $stmt -> execute();
    $stuednts = $stmt->fetchAll();
}
catch(PDOEexception $e){
    $errorMessage = 'Erreur lors operation.';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apprenants · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
 <?php
 print_r($stuednts);
 echo $supprime;
 ?>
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
        <h1>Apprenants</h1>
        <p class="subtitle">Les apprenants de la classe.</p>
    </div>
    <a class="btn" href="../apprenants/create.php">+ Ajouter un apprenant</a>
</div>

<!-- Message de succès -->
<!-- <div class="alert alert-success">L'apprenant a bien été enregistré.</div> -->

<!-- Tableau des apprenants -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nom et Prénom</th>
                <th>Email</th>
                <th>Classe</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($stuednts as $student):?>
                <tr>
                    <td><?=$student['nom_prenom']?></td>
                    <td><?=$student['email']?></td>
                    <td><span class="badge"><?=$student['classe']?></span></td>
                    <td class="actions">
                        <a class="btn btn-light btn-sm" href="../apprenants/edit.php?id=<?=$student['id']?>">Modifier</a>
                        <form method="post" action="index.php">
                            <input type="hidden" name="id" value= <?=$student['id']?>>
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
