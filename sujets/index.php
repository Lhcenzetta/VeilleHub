<?php 
require "/Users/lait-zet/Desktop/VeilleHub/config/db.php";

$erreur_suppression = null;
$supprime = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

        $check = $pdo->prepare('SELECT COUNT(*) FROM presentations WHERE sujet_id = :id');
        $check->execute(['id' => $id]);

        if ((int) $check->fetchColumn() > 0) {
            $erreur_suppression = "Ce sujet a déjà été présenté : il ne peut pas être supprimé.";
        } else {
            $stmt = $pdo->prepare('DELETE FROM sujets WHERE id = :id');
            $stmt->execute(['id' => $id]);
            $supprime = $stmt->rowCount();
        }
    } catch (PDOException $e) {
        die("Some thing go wrong " . $e->getMessage());
    }
}
$data = $pdo->query("SELECT sujets.id, sujets.titre , sujets.categorie , sujets.difficulte , formateurs.nom_prenom FROM formateurs JOIN sujets ON formateurs.id = sujets.formateur_id")->fetchAll();
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sujets · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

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
        <h1>Sujets de veille</h1>
        <p class="subtitle">Les sujets proposés par l'équipe pédagogique.</p>
    </div>
    <a class="btn" href="../sujets/create.php">+ Ajouter un sujet</a>
</div>

<!-- Message de succès -->
<!-- <div class="hidden alert alert-success">Le sujet a bien été enregistré.</div> -->
 <?php if ($erreur_suppression === null): ?>
    <div class="alert alert-success">Le sujet a bien été enregistré.</div>
<?php endif; ?>

<?php if ($erreur_suppression !== null): ?>
    <div class="alert alert-error"><?= htmlspecialchars($erreur_suppression, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<!-- Tableau des sujets -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Difficulté</th>
                <th>Proposé par</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($data as $sujet):?>
                <tr>
                    <td><?= $sujet["titre"]?></td>
                    <td><span class="badge"><?= $sujet["categorie"]?></span></td>
                    <td><span class="badge badge-green"> <?= match ((int)$sujet["difficulte"]) {
            1 => "Facile",
            2 => "Moyen",
            3 => "Difficile",
            default => "Inconnue"
        } ?></span></td>
                    <td><?= $sujet["nom_prenom"]?></td>
                    <td class="actions">
                        <a class="btn btn-light btn-sm" href="../sujets/edit.php?id=<?=$sujet["id"]?>">Modifier</a>
                        <form method="post" action="index.php">
                            <input type="hidden" name= "id"  value = <?= $sujet["id"]?>>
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
