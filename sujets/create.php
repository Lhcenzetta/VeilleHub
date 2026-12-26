
<?php 
    require "/Users/lait-zet/Desktop/VeilleHub/config/db.php";
    $errors = [];
    $allowedCategories = ['front', 'back', 'bdd', 'outils', 'soft_skills'];

    if($_SERVER["REQUEST_METHOD"] == 'POST'){
        $titre = trim($_POST['titre'] ?? '');
        $categorie = trim($_POST['categorie'] ?? '');
        $difficulte = trim($_POST['difficulte'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $formateur_id = trim($_POST['formateur_id'] ?? '');

        if ($titre === '') {
            $errors[] = 'Le titre est obligatoire.';
        } elseif (mb_strlen($titre) < 3) {
            $errors[] = 'Le titre doit contenir au moins 3 caractères.';
        }

        if ($categorie === '' || !in_array($categorie, $allowedCategories, true)) {
            $errors[] = 'La catégorie est obligatoire.';
        }

        if (!in_array($difficulte, ['1', '2', '3'], true)) {
            $errors[] = 'La difficulté doit être 1, 2 ou 3.';
        }

        if ($formateur_id === '' || !ctype_digit($formateur_id) || (int) $formateur_id <= 0) {
            $errors[] = 'Le formateur est obligatoire.';
        }
        try {
            $pdo -> query("INSERT INTO sujets (titre , categorie, difficulte, description , formateur_id) VALUES('$titre', '$categorie', '$difficulte', '$description','$formateur_id')");
            header("location: index.php");
        }
        catch (PDOException $e) {
            error_log('VeilleHub create sujet error: ' . $e->getMessage());
            $errors[] = 'Une erreur serveur est survenue lors de l’enregistrement. Veuillez réessayer.';
        }
        
    }

    $formateurs = $pdo->query("SELECT  * from formateurs")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un sujet · VeilleHub</title>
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
        <h1>Ajouter un sujet</h1>
        <p class="subtitle">Un nouveau sujet de veille pour la classe.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<?php if (!empty($errors)): ?>
    <div class="alert alert-error" role="alert">
        Merci de corriger les erreurs suivantes :
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="create.php" novalidate>
        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="" placeholder="Ex. Docker pour les débutants">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="">— Choisir —</option>
                    <option value="front">Frontend</option>
                    <option value="back">Backend</option>
                    <option value="bdd">Base de données</option>
                    <option value="outils">Outils</option>
                    <option value="soft_skills">Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="">— Choisir —</option>
                    <option value="1">1 · Facile</option>
                    <option value="2">2 · Moyen</option>
                    <option value="3">3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <option value="">— Choisir un formateur —</option>
                <?php foreach($formateurs as $formateur): ?>
                    <option value=<?= $formateur["id"]?>><?= $formateur["nom_prenom"]?></option>
                <?php endforeach;?> 
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description" placeholder="Ce que la veille doit couvrir…"></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../sujets/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>

