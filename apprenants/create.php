<?php
require "/Users/lait-zet/Desktop/VeilleHub/config/db.php";
$errors = [];
if($_SERVER["REQUEST_METHOD"] == 'POST'){
    $nom_prenom = trim($_POST['nom_prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $classe = trim($_POST['classe'] ?? 'A1');

    if ($classe === '') {
        $classe = 'A1';
    }

    if ($nom_prenom === '') {
        $errors[] = "Le nom et prénom sont obligatoires.";
    }

    if ($email === '') {
        $errors[] = "L'adresse email est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'adresse email n'est pas valide.";
    }
    if(empty($errors)){
        try {
            $stmt = $pdo->prepare("INSERT INTO apprenants (nom_prenom, email, classe) VALUES (:nom_prenom, :email, :classe)");
            $stmt->execute([
                'nom_prenom' => $nom_prenom,
                'email'      => $email,
                'classe'     => $classe,
            ]);
            header("Location: index.php");
            exit;
        }
        catch (PDOException $e) {
            error_log('VeilleHub apprenants/create.php error: ' . $e->getMessage());
            $sqlState = $e->getCode();
            $driverCode = $e->errorInfo[1] ?? null;

            if ($sqlState === '23000' || $driverCode === 1062 || $driverCode === 23505) {
                $errors[] = "Cette adresse email est déjà utilisée.";
            } else {
                $errors[] = "Erreur serveur : impossible d'enregistrer l'apprenant pour le moment.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un apprenant · VeilleHub</title>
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
        <h1>Ajouter un apprenant</h1>
        <p class="subtitle">Inscrire un apprenant dans VeilleHub.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.html">← Retour à la liste</a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error" role="alert">
        Merci de corriger les erreurs suivantes :
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="POST" action="" novalidate>
        <div class="form-row">
            <div>
                <label for="nom_prenom">Nom & Prenom</label>
                <input type="text" id="nom_prenom" name="nom_prenom" value="">
            </div>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="" placeholder="prenom.nom@example.com">
        </div>

        <div>
            <label for="classe">Classe <span class="hint">(A1 par défaut)</span></label>
            <input type="text" id="classe" name="classe" value="A1">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../apprenants/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
