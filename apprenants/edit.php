<?php
require __DIR__ . '/../config/db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$errorMessage = null;
$successMessage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_prenom = trim($_POST['nom_prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $classe = trim($_POST['classe'] ?? '');

    try {
        $sql = 'UPDATE apprenants
                SET nom_prenom = :nom_prenom, email = :email, classe = :classe
                WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nom_prenom' => $nom_prenom,
            'email'      => $email,
            'classe'     => $classe,
            'id'         => $id,
        ]);
        header('Location: index.php?msg=updated');

    } catch (PDOException $e) {
        $errorMessage = 'Erreur lors de la mise à jour de l\'apprenant.';
    }
}

$stmt = $pdo->prepare('SELECT id, nom_prenom, email, classe FROM apprenants WHERE id = :id');
$stmt->execute(['id' => $id]);
$apprenant = $stmt->fetch();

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
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<div class="page-head">
    <div>
        <h1>Modifier un apprenant</h1>
        <p class="subtitle">Mettre à jour les informations de l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.php">← Retour à la liste</a>
</div>

<?php if ($errorMessage !== null): ?>
    <div class="alert alert-error"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<section class="card">
    <form class="form" method="POST" action="edit.php?id=<?= (int) $id ?>" novalidate>
        <input type="hidden" name="id" value="<?= (int) $id ?>">

        <div class="form-row">
            <div>
                <label for="nom_prenom">Nom & Prénom</label>
                <input type="text" id="nom_prenom" name="nom_prenom"
                       value="<?= htmlspecialchars($apprenant['nom_prenom'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="<?= htmlspecialchars($apprenant['email'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div>
            <label for="classe">Classe</label>
            <input type="text" id="classe" name="classe"
            value="<?= htmlspecialchars($apprenant['classe'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../apprenants/index.php">Annuler</a>
        </div>
    </form>
</section>
</main>
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>