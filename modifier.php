<?php
include("connexion.php");

if(!isset($_GET['id'])) {
    header("Location: liste.php");
    exit();
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM oeuvre WHERE idOeuvre = $id";
$resultat = mysqli_query($connexion, $sql);
$data = mysqli_fetch_assoc($resultat);

if(!$data) {
    header("Location: liste.php");
    exit();
}


$artistes = mysqli_query($connexion, "SELECT * FROM artiste");
$categories = mysqli_query($connexion, "SELECT * FROM categorie");
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une oeuvre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h2 class="mb-0">Modifier une oeuvre</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="id" value="<?php echo $data['idOeuvre']; ?>">

                            <div class="mb-3">
                                <label for="oeuvre" class="form-label">Oeuvre :</label>
                                <input type="text" class="form-control" id="oeuvre" name="oeuvre" 
                                       value="<?php echo htmlspecialchars($data['nom']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="auteur" class="form-label">Auteur :</label>
                                <input type="text" class="form-control" id="auteur" name="auteur" 
                                       value="<?php echo htmlspecialchars($data['description']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="annee" class="form-label">Année :</label>
                                <input type="number" class="form-control" id="annee" name="annee" 
                                       value="<?php echo htmlspecialchars($data['annee']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="idArtiste" class="form-label">Artiste :</label>
                                <select class="form-select" id="idArtiste" name="artiste_id">
                                    <option value="">Aucun artiste</option>
                                    <?php while ($art = mysqli_fetch_assoc($artistes)): ?>
                                        <option value="<?php echo $art['idArtiste']; ?>"
                                            <?php if ($data['idArtiste'] == $art['idArtiste']) echo 'selected'; ?>>
                                            <?php echo htmlspecialchars($art['nom']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="idCategorie" class="form-label">Catégorie :</label>
                                <select class="form-select" id="idCategorie" name="categorie" required>
                                    <option value="">Sélectionnez une catégorie</option>
                                    <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                                        <option value="<?php echo $cat['idCategorie']; ?>"
                                            <?php if ($data['idCategorie'] == $cat['idCategorie']) echo 'selected'; ?>>
                                            <?php echo htmlspecialchars($cat['nomCategorie']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="liste.php" class="btn btn-secondary">Retour à la liste</a>
                                <button type="submit" name="modifier" class="btn btn-warning">Modifier</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
if (isset($_POST['modifier'])) {

    $id = intval($_POST['id']);
    $oeuvre = mysqli_real_escape_string($connexion, $_POST['oeuvre']);
    $auteur = mysqli_real_escape_string($connexion, $_POST['auteur']);
    $annee = intval($_POST['annee']);
    $artiste_id = intval($_POST['artiste_id']);
    $categorie = intval($_POST['categorie']);

    $update = "UPDATE oeuvre 
               SET nom='$oeuvre', description='$auteur', annee='$annee', idArtiste='$artiste_id', idCategorie='$categorie'
               WHERE idOeuvre=$id";

    if (mysqli_query($connexion, $update)) {
        header("Location: liste.php");
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
}
?>