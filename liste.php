<?php
include("connexion.php");

$sql = "SELECT o.*, a.nom AS nom_artiste, c.nomCategorie
FROM oeuvre o
JOIN artiste a ON o.idArtiste = a.idArtiste
JOIN categorie c ON o.idCategorie = c.idCategorie
ORDER BY o.idOeuvre DESC";

$resultat = mysqli_query($connexion, $sql);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des oeuvres</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body>
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Liste des oeuvres</h2>
                <a href="formulaire.php" class="btn btn-light">
                    <i class="bi bi-plus-circle"></i> Ajouter une oeuvre
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Oeuvre</th>
                                <th>Auteur</th>
                                <th>Année</th>
                                <th>Artiste</th>
                                <th>Catégorie</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($resultat)) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nom']); ?></td>
                                <td><?php echo htmlspecialchars($row['description']); ?></td>
                                <td><?php echo htmlspecialchars($row['annee']); ?></td>
                                <td><?php echo htmlspecialchars($row['nom_artiste']); ?></td>
                                <td><?php echo htmlspecialchars($row['nomCategorie']); ?></td>
                                <td class="text-center">
                                    <a href="modifier.php?id=<?php echo $row['idOeuvre']; ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i> Modifier
                                    </a>
                                    <a href="supprimer.php?id=<?php echo $row['idOeuvre']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette oeuvre ?')">
                                        <i class="bi bi-trash"></i> Supprimer
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>