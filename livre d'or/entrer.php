<?php

include("connexionDb.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mdp     = $_POST["mdp"];
    $cmdp    = $_POST["cmdp"];
    if ($mdp !== $cmdp) {
        echo"<h3 style='color:red;'>Les mots de passe ne correspondent pas.</h3>";
        exit();
    }


    $nom     = $_POST["nom"] ;
    $prenom  = $_POST["prenom"] ;
    $mail    = $_POST["mail"] ;
    $d_naiss = $_POST["date_naissance"];


    // préparation de la requête
    $inserer = "INSERT INTO inscription (nom, prenom, d_naissance, mail, mdp)
                VALUES ('$nom', '$prenom', '$d_naiss', '$mail', '$mdp')";

    mysqli_query($bdd, $inserer);
    mysqli_close($bdd);

    echo "<h2 align='center'>Merci. Vos données sont bien insérées !!!</h2>";
    echo "<a href='accuille.html'><br>Cliquer ici pour vous connecter</a>";
} else {
    echo "Aucune donnée envoyée.";
}
?>
