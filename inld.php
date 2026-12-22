<!-- <?php
require "config/db.php";

$AVG_Sujet = $pdo -> query("SELECT sujets.titre , ROUND(AVG(presentations. note_sur_20),2) FROM sujets LEFT JOIN presentations ON presentations.sujet_id = sujets.id WHERE presentations.note_sur_20  IS NOT NULL GROUP BY sujets.titre")->fetchAll();

print_r( $AVG_Sujet);
?>
 -->



<!-- <?php

// require "config/db.php";

// $sql = "SELECT * FROM sujets";

// $nb_apprenants = $pdo->query($sql)-> fetchAll();

// print_r($nb_apprenants);
?> -->