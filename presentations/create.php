<?php 
    require "/Users/lait-zet/Desktop/VeilleHub/config/db.php";
    if($_SERVER["REQUEST_METHOD"] == 'POST'){
        $apprenant_id = (int) $_POST['apprenant_id'];
        $sujet_id =  (int) $_POST["sujet_id"];
        $date_presentation = $_POST["date_presentation"];
        try {
            $pdo -> query("INSERT INTO presentations (apprenant_id, sujet_id , date_presentation) VALUES('$apprenant_id', '$sujet_id', '$date_presentation')");
        }
        catch(PDOException $e){
            
            die("test: " . $e->getMessage());
        }
        header("location: index.php");
    }
    $apprenants = $pdo->query("SELECT  * from apprenants")->fetchAll();
    $sujets = $pdo->query("SELECT  * from sujets")->fetchAll();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planifier une présentation · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
 <!-- <?php 
 print_r($apprenants);
 var_dump("\n");
  var_dump("\n");
   var_dump("\n");
 print_r($sujets);
 ?> -->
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
        <h1>Planifier une présentation</h1>
        <p class="subtitle">Choisir un apprenant, un sujet et une date.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.html">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <li>Cet apprenant a déjà présenté ce sujet.</li>
    </ul>
</div>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="create.php" novalidate>
        <div class="form-row">
            <div>
                    <label for="apprenant_id">Apprenant</label>
                    <select id="apprenant_id" name="apprenant_id">
                        <option value="">— Choisir un apprenant —</option>
                        <?php foreach($apprenants as $apprenant): ?>
                            <option value="<?= $apprenant['id']?>"><?= $apprenant['nom_prenom']?></option>
                        <?php endforeach ;?>
                    </select>
            </div>
            <div>
                    <label for="sujet_id">Sujet</label>
                    <select id="sujet_id" name="sujet_id">
                        <option value="">— Choisir un sujet —</option>
                        <?php foreach($sujets as $sujet): ?>
                            <option value="<?= $sujet['id']?>"><?=$sujet['titre']?></option>
                         <?php endforeach ;?>
                    </select>
            </div>
        </div>

        <div>
            <label for="date_presentation">Date de la présentation</label>
            <input type="date" id="date_presentation" name="date_presentation" value="">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Planifier</button>
            <a class="btn btn-light" href="../presentations/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
