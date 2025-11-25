<?php
session_start();
include("connexionDb.php");

if (!isset($_SESSION['id_inscrit'])) {
    die("Vous devez être connecté pour voir cette page.");
}

$id_user = $_SESSION['id_inscrit'];

if (!isset($_GET['user'])) {
    die("Aucun utilisateur sélectionné.");
}

$id_contact = $_GET['user'];

// Récupérer les infos du destinataire
$sql_user = "SELECT prenom, nom FROM inscription WHERE id_inscrit='$id_contact'";
$res_user = mysqli_query($bdd, $sql_user);
$contact = mysqli_fetch_assoc($res_user);

// Envoyer un message privé
if (isset($_POST['envoyer'])) {
    $message = mysqli_real_escape_string($bdd, $_POST['message']);
    if (!empty($message)) {
        mysqli_query($bdd, "INSERT INTO messages (S_id, R_id, contenu, send_time) VALUES ('$id_user', '$id_contact', '$message', NOW())");
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Conversation avec <?php echo $contact['prenom']." ".$contact['nom']; ?></title>
<link rel="stylesheet" href="mainStyle.css">
</head>
<body>

<h2>Conversation avec <?php echo $contact['prenom']." ".$contact['nom']; ?></h2>

<div class="conversation">
<?php
$sql_messages = "
SELECT S_id, contenu, send_time 
FROM messages
WHERE (S_id='$id_user' AND R_id='$id_contact')
   OR (S_id='$id_contact' AND R_id='$id_user')
ORDER BY send_time ASC
";

$res_messages = mysqli_query($bdd, $sql_messages);

if ($res_messages && mysqli_num_rows($res_messages) > 0) {
    while ($row = mysqli_fetch_assoc($res_messages)) {
        $sender = ($row['S_id'] == $id_user) ? "Vous" : $contact['prenom'];
        echo "<p><strong>".$sender.":</strong> ".$row['contenu']." <em>(".$row['send_time'].")</em></p>";
    }
} else {
    echo "<p>Aucun message pour le moment.</p>";
}
?>
</div>

<!-- Formulaire pour envoyer un nouveau message -->
<form method="POST">
    <textarea name="message" rows="4" placeholder="Écrire un message..." required></textarea><br>
    <button type="submit" name="envoyer">Envoyer</button>
</form>

<a href="main.php">Retour aux discussions</a>

<?php mysqli_close($bdd); ?>
</body>
</html>
