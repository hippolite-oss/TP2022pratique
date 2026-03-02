<?php
include("connexion.php");

// récupérer les artistes
$artistes = mysqli_query($connexion, "SELECT * FROM artiste ORDER BY nom ASC");
$categories = mysqli_query($connexion, "SELECT * FROM categorie ORDER BY nomCategorie ASC");

?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une oeuvre</title>
    <!-- Bootstrap CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h2 class="mb-0">Ajouter une oeuvre</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="ajouter.php">
                            <div class="mb-3">
                                <label for="oeuvre" class="form-label">Oeuvre :</label>
                                <input type="text" class="form-control" id="oeuvre" name="oeuvre" >
                            </div>

                            <div class="mb-3">
                                <label for="auteur" class="form-label">Auteur :</label>
                                <input type="text" class="form-control" id="auteur" name="auteur" >
                            </div>

                            <div class="mb-3">
                                <label for="annee" class="form-label">Année :</label>
                                <input type="number" class="form-control" id="annee" name="annee" >
                            </div>

                            <div class="mb-3">
                                <label for="artiste_id" class="form-label">Choisir un artiste :</label>
                                <select class="form-select" id="artiste_id" name="artiste_id" required>
                                    <option value="">-- Sélectionner un artiste --</option>
                                    <?php while ($artiste = mysqli_fetch_assoc($artistes)) { ?>
                                        <option value="<?php echo $artiste['idArtiste']; ?>">
                                            <?php echo $artiste['nom']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="categorie" class="form-label">Catégorie :</label>
                                <select class="form-select" id="categorie" name="categorie" required>
                                    <option value="">-- Sélectionner une catégorie --</option>
                                    <?php while ($cat = mysqli_fetch_assoc($categories)) { ?>
                                        <option value="<?php echo $cat['idCategorie']; ?>">
                                            <?php echo $cat['nomCategorie']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="liste.php" class="btn btn-secondary">Retour à la liste</a>
                                <button type="submit" name="ajouter" class="btn btn-primary">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    



<!-- Bootstrap JS -->
    <script src="js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript pour confirmation de suppression -->
    <script>

</body>

</html>