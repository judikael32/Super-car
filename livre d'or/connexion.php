<?php
session_start();
include("connexionDb.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $mail = mysqli_real_escape_string($bdd, $_POST["mail"]);
    $mdp  = mysqli_real_escape_string($bdd, $_POST["mdp"]);

    
    $sql = "SELECT id_inscrit, nom, prenom, mdp FROM inscription WHERE mail='$mail' LIMIT 1";
    $result = mysqli_query($bdd, $sql);

    if (!$result) {
        die("Erreur SQL : " . mysqli_error($bdd));
    }

    if (mysqli_num_rows($result) == 0) {
        echo "<h3 style='color:red;'>Adresse e-mail introuvable.</h3>";
    } else {
        $row = mysqli_fetch_assoc($result);

        if ($mdp === $row['mdp']) {
          
            $_SESSION['id_inscrit'] = $row['id_inscrit'];
            $_SESSION['nom'] = $row['nom'];
            $_SESSION['prenom'] = $row['prenom'];
             echo "<a href='main.php'>continuer </a>";

        } else {
            echo "<h3 style='color:red;'>Mot de passe incorrect.</h3>";
        }
    }

    mysqli_free_result($result);
    mysqli_close($bdd);
}
?>
