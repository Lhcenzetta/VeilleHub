<?php 
require "/Users/lait-zet/Desktop/VeilleHub/config/db.php";
$id = $_GET[('id')] ;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {
    $nom_prenom = $_POST['nom_prenom'];
    $email =  $_POST["email"];
    $classe  = $_POST["classe"];
    $check = True ;
    try {
        $sql = 'UPDATE apprenants SET nom_prenom  = :nom_prenom , email = :email, classe = :classe WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nom_prenom ' => $nom_prenom ,
            'email' => $email,
            'classe'   => $classe,
            'id'           => $id,
        ]);

        header('Location: index.php?msg=updated');
        exit;
    } catch (PDOException $e) {
        $errorMessage = 'Erreur lors de la mise à jour du sujet.';
    }
}
?> 
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un apprenant · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php 
echo $check;
?>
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
        <h1>Modifier un apprenant</h1>
        <p class="subtitle">Mettre à jour les informations de l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.html">← Retour à la liste</a>
</div>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="POST" action="edit.php?id=<?=$id?>" novalidate>
        <input type="hidden" name="id" value="1">

        <div class="form-row">
            <div>
                <label for="nom_prenom">Nom & Prénom</label>
                <input type="text" id="nom_prenom" name="nom_prenom" value="">
            </div>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="">
        </div>

        <div>
            <label for="classe">Classe</label>
            <input type="text" id="classe" name="classe" value="">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../apprenants/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
