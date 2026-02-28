<?php
include("connexion.php");

if(isset($_POST['ajouter'])){
    
    $oeuvre = mysqli_real_escape_string($connexion, $_POST['oeuvre']);
    $auteur = mysqli_real_escape_string($connexion, $_POST['auteur']);
    $annee = intval($_POST['annee']);
    $artiste_id = intval($_POST['artiste_id']);
    $categorie = intval($_POST['categorie']);

    $sql = "INSERT INTO oeuvre 
            (nom, description, annee, idArtiste, idCategorie)
            VALUES 
            ('$oeuvre', '$auteur', '$annee', '$artiste_id', '$categorie')";

    if(mysqli_query($connexion, $sql)){
        header("Location: liste.php");
        exit();
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
}
?>