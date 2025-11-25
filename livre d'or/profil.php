<?php 
session_start();
include('connexionDb.php');

if (!isset($_SESSION['id_inscrit'])) {
    die("Vous devez être connecté pour voir cette page.");
}

$id_user = $_SESSION['id_inscrit'];

// Récupération des infos de l'utilisateur
$sql = "SELECT * FROM inscription WHERE id_inscrit = '$id_user'";
$result = mysqli_query($bdd, $sql);

if (!$result) {
    die("Erreur SQL : " . mysqli_error($bdd));
}

$user = mysqli_fetch_assoc($result);

// ----------------------------------
// TRAITEMENT DU FORMULAIRE
// ----------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $nom = mysqli_real_escape_string($bdd, $_POST['nom']);
    $prenom = mysqli_real_escape_string($bdd, $_POST['prenom']);
    $mdp = mysqli_real_escape_string($bdd, $_POST['mdp']);
    $date = mysqli_real_escape_string($bdd, $_POST['date_naissance']);

    $update = "
        UPDATE inscription 
        SET nom = '$nom', prenom = '$prenom', mdp = '$mdp', date_naissance='$date'
        WHERE id_inscrit = '$id_user'
    ";
    
    if (mysqli_query($bdd, $update)) {
        echo "<p style='color:green;'>Informations mises à jour avec succès !</p>";
        // Recharger les données mises à jour
        $result = mysqli_query($bdd, $sql);
        $user = mysqli_fetch_assoc($result);
    } else {
        echo "<p style='color:red;'>Erreur lors de la mise à jour.</p>";
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier votre profil</title>
</head>
<body>

<h2>Bonjour <?php echo $user['prenom'] . " " . $user['nom']; ?> !</h2>

<form action="" method="POST">
    <label>Modifier votre nom :</label><br>
    <input type="text" name="nom" value="<?php echo $user['nom']; ?>"><br><br>

    <label>Modifier votre prénom :</label><br>
    <input type="text" name="prenom" value="<?php echo $user['prenom']; ?>"><br><br>

    <label>Modifier votre mot de passe :</label><br>
    <input type="text" name="mdp" value="<?php echo $user['mdp']; ?>"><br><br>

    <label>Modifier votre date de naissance :</label><br>
    <input type="date" name="date_naissance" value="<?php echo $user['date_naissance']; ?>"><br><br>

    <input type="submit" value="Modifier">
</form>

</body>
</html>
