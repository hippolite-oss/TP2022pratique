<?php
include("connexion.php");

if(!isset($_GET['id'])) {
    header("Location: liste.php");
    exit();
}

$id = intval($_GET['id']);

$sql = "DELETE FROM oeuvre WHERE idOeuvre = $id";

if(mysqli_query($connexion, $sql)){
    header("Location: liste.php");
} else {
    echo "Erreur : " . mysqli_error($connexion);
}
?>