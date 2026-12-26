<?php 
require "/Users/lait-zet/Desktop/VeilleHub/config/db.php";
$errors = [];

$id = $_GET[('id')];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {
    $titre = trim($_POST['titre'] ?? '');
    $categorie = $_POST['categorie'] ?? '';
    $difficulte_update = (int) ($_POST['difficulte'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $formateur_id = (int) ($_POST['formateur_id'] ?? 0);

    if ($titre === '') {
            $errors[] = 'Le titre est obligatoire.';
        } 
    elseif (mb_strlen($titre) < 3) {
        $errors[] = 'Le titre doit contenir au moins 3 caractères.';
    }   
    if(empty($errors)){ 
        try {
            $sql = 'UPDATE sujets SET titre = :titre, categorie = :categorie, difficulte = :difficulte, description = :description, formateur_id = :formateur_id WHERE id = :id';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'titre'        => $titre,
                'categorie'    => $categorie,
                'difficulte'   => $difficulte_update,
                'description'  => $description,
                'formateur_id' => $formateur_id,
                'id'           => $id,
            ]);

            header('Location: index.php?msg=updated');
            exit;
        } catch (PDOException $e) {
            error_log('VeilleHub edit.php UPDATE error: ' . $e->getMessage());
            $errors[] = 'Erreur serveur : impossible de mettre à jour le sujet pour le moment.';
        }
    }
}


try{
    $sql = ("SELECT sujets.id, sujets.titre , sujets.categorie , sujets.difficulte, sujets.description, formateurs.nom_prenom FROM formateurs JOIN sujets ON formateurs.id = sujets.formateur_id");
    $stmt = $pdo -> prepare($sql);
    $stmt -> execute();
    $data = $stmt->fetchAll();

}
catch(PDOEexception  $e){
    die("Something goes wrong" . $e -> getMessage());
}
foreach($data as $dat){
    if($dat["id"] == $id ){
        $data_concernce = $dat;
    }
}
$formateurs = $pdo->query("SELECT  * from formateurs")->fetchAll();
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un sujet · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php
    
    $categorieActuelle = $data_concernce['categorie'] ?? '';
    $categories = [
        'front'       => 'Frontend',
        'back'        => 'Backend',
        'bdd'         => 'Base de données',
        'outils'      => 'Outils',
        'soft_skills' => 'Soft skills',
    ];
    $difficuleActuelle = $data_concernce['difficulte'] ?? '';
    $formateurAcutelle = $data_concernce['nom_prenom]'] ?? '';
    $difficulet = [
        '1' => "1 · Facile",
        '2' => "2 · Moyen",
        '3' => "3 · Difficile"
    ];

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
        <h1>Modifier un sujet</h1>
        <p class="subtitle">Mettre à jour les informations du sujet.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.html">← Retour à la liste</a>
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
    <form class="form" method="POST" action="edit.php?id=<?= $id ?>" novalidate>
        <input type="hidden" name="id" value="1">

        <div>
            <label for="titre">Titre</label>
            <label > <?=$data_concernce['titre']?></label>
            <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($data_concernce['titre'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <?php foreach ($categories as $value => $label): ?>
                        <option value="<?= htmlspecialchars($value) ?>"
                            <?= $categorieActuelle === $value ? 'selected' : '' ?>>
                            <?= htmlspecialchars($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <?php foreach($difficulet as $value => $label) : ?>
                        <option value = "<?= htmlspecialchars($value )?>" 
                            <?= $difficuleActuelle === $value ? 'selected' : ''?>>
                            <?= htmlspecialchars($label) ?>
                        </option>
                    <?php endforeach;?>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <?php foreach($formateurs as $formateur): ?>
                    <option value="<?= $formateur['id']?>" 
                    <?= $formateurAcutelle === $formateur ? 'selected' : ''?>><?= htmlspecialchars($formateur["nom_prenom"])?></option>
                <?php endforeach ;?>
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description"><?= $data_concernce['description'] ?></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../sujets/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
