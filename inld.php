<!-- <?php
require "config/db.php";

$data = $pdo->query("SELECT sujets.titre , sujets.categorie , sujets.difficulte , formateurs.nom_prenom FROM formateurs JOIN sujets ON formateurs.id = sujets.formateur_id")->fetchAll();
// foreach($data_sujet as $sujet ){
//     echo $sujet["id"];
// }
print_r($data)
?>
 -->



<!-- <?php

// require "config/db.php";

// $sql = "SELECT * FROM sujets";

// $nb_apprenants = $pdo->query($sql)-> fetchAll();

// print_r($nb_apprenants);
?> -->