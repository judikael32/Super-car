<?php
include("connexionDb.php");

// Nom de la table à afficher
$table = "inscription";

$sql = "SELECT * FROM $table";
$result = mysqli_query($bdd, $sql);

if (!$result) {
    die("Erreur SQL : " . mysqli_error($bdd));
}

echo "<h1>Contenu de la table : $table</h1>";

if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='10' cellspacing='0'>";
    
    // Afficher les noms de colonnes
    echo "<tr>";
    while ($field = mysqli_fetch_field($result)) {
        echo "<th>" . $field->name . "</th>";
    }
    echo "</tr>";

    // Afficher les lignes
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        foreach ($row as $val) {
            echo "<td>" . $val . "</td>";
        }
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<p>Aucune donnée trouvée.</p>";
}

mysqli_close($bdd);
?>
