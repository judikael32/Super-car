<?php
session_start();
include("connexionDb.php");

if (!isset($_SESSION['id_inscrit'])) {
    die("Vous devez être connecté pour voir cette page.");
}

$id_user = $_SESSION['id_inscrit'];

// Envoyer un nouveau message privé

if (isset($_POST['envoyer_prive'])) {
    $destinataire = $_POST['destinataire'];
    $message_prive = mysqli_real_escape_string($bdd, $_POST['message_prive']);
    if (!empty($message_prive)) {
        mysqli_query($bdd, "INSERT INTO messages (S_id, R_id, contenu, send_time) VALUES ('$id_user', '$destinataire', '$message_prive', NOW())");
        echo "<p style='color:green; text-align:center;'>Message privé envoyé avec succès !</p>";
    }
}

// Envoyer un message public
if (isset($_POST['envoyer_public'])) {
    $message_pub = mysqli_real_escape_string($bdd, $_POST['message_public']);
    if (!empty($message_pub)) {
        mysqli_query($bdd, "INSERT INTO messages_publics (id_user, contenu, send_time) VALUES ('$id_user', '$message_pub', NOW())");
        echo "<p style='color:green; text-align:center;'>Message public envoyé avec succès !</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Messagerie</title>
<link rel="stylesheet" href="mainStyle.css">
</head>
<body>
<div class="message">

<!-- ========================= -->
<!-- Messages privés existants -->
<!-- ========================= -->
<div class="message_prive">
<h2>Vos discussions privées</h2>

<?php
$sql_discussions = "
SELECT DISTINCT 
    CASE 
        WHEN S_id = '$id_user' THEN R_id 
        ELSE S_id 
    END AS contact_id
FROM messages
WHERE S_id = '$id_user' OR R_id = '$id_user'
ORDER BY contact_id ASC
";

$res_discussions = mysqli_query($bdd, $sql_discussions);

if ($res_discussions && mysqli_num_rows($res_discussions) > 0) {
    echo "<ul style='list-style:none; padding:0;'>";
    while ($row = mysqli_fetch_assoc($res_discussions)) {
        $id_contact = $row['contact_id'];
        $sql_user = "SELECT prenom, nom FROM inscription WHERE id_inscrit='$id_contact'";
        $res_user = mysqli_query($bdd, $sql_user);
        $user = mysqli_fetch_assoc($res_user);

        echo "<li style='margin-bottom:10px;'>";
        echo $user['prenom']." ".$user['nom'];
        echo " <a href='message.php?user=$id_contact'><button type='button'>Accéder</button></a>";
        echo "</li>";
    }
    echo "</ul>";
} else {
    echo "<p>Vous n'avez aucune discussion pour le moment.</p>";
}
mysqli_free_result($res_discussions);
?>

<hr>

<!-- Nouveau message privé via select -->
<h2>Envoyer un nouveau message privé</h2>
<form method="POST">
    <label for="destinataire">Choisir un utilisateur :</label>
    <select name="destinataire" id="destinataire" required>
        <option value="">-- Sélectionner --</option>
        <?php
        $sql_users = "SELECT id_inscrit, prenom, nom FROM inscription WHERE id_inscrit != '$id_user' ORDER BY prenom ASC";
        $res_users = mysqli_query($bdd, $sql_users);
        if ($res_users && mysqli_num_rows($res_users) > 0) {
            while ($row = mysqli_fetch_assoc($res_users)) {
                echo "<option value='".$row['id_inscrit']."'>".$row['prenom']." ".$row['nom']."</option>";
            }
        }
        mysqli_free_result($res_users);
        ?>
    </select><br><br>

    <textarea name="message_prive" rows="3" placeholder="Écrire un message..." required></textarea><br>
    <button type="submit" name="envoyer_prive">Envoyer</button>
</form>
</div>

<!-- ========================= -->
<!-- Messages publics -->
<!-- ========================= -->
<div class="message_public">
<h2>Messages publics</h2>

<?php
$sql_public = "
SELECT m.contenu, m.send_time, u.prenom, u.nom
FROM messages_publics m
JOIN inscription u ON m.id_user = u.id_inscrit
ORDER BY m.send_time DESC
";

$res_public = mysqli_query($bdd, $sql_public);

if ($res_public && mysqli_num_rows($res_public) > 0) {
    while ($row = mysqli_fetch_assoc($res_public)) {
        echo "<div style='margin-bottom:10px; border-bottom:1px solid #ddd; padding-bottom:5px;'>";
        echo "<strong>".$row['prenom']." ".$row['nom']."</strong> ";
        echo "(". $row['send_time'] .")<br>";
        echo $row['contenu'];
        echo "</div>";
    }
} else {
    echo "<p>Aucun message public pour le moment.</p>";
}
?>

<!-- Formulaire pour poster un message public -->
<form method="POST">
    <textarea name="message_public" rows="3" placeholder="Écrire un message public..." required></textarea><br>
    <button type="submit" name="envoyer_public">Envoyer</button>
</form>

<?php mysqli_close($bdd); ?>
</div>
</div>
</body>
</html>
