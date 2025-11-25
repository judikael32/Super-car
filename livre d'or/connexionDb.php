<?php
$host="localhost";
$root="root";
$pass="";
$Database="db_livre_d_or";

$bdd = mysqli_connect($host, $root, $pass, $Database);
if (!$bdd){
			echo "Connexion non-reussie à MySQL: " . mysqli_connect_error();
	} 
mysqli_set_charset($bdd, "utf8");
?>