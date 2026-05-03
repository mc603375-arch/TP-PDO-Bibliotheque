<?php
require_once __DIR__ . '/../classes/Categorie.php';

$categorie  = new Categorie();
$categories = $categorie->getTous();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Catégories</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav>
    <a href="../index.php" class="logo">📚 Bibliothèque</a>
    <ul>
        <li><a href="../auteurs/liste.php">Auteurs</a></li>
        <li><a href="../categories/liste.php">Catégories</a></li>
        <li><a href="../livres/liste.php">Livres</a></li>
    </ul>
</nav>

<div class="container">
    <h1>🏷️ Liste des Catégories</h1>

    <a href="ajouter.php" class="btn btn-primary" style="margin-bottom: 20px;">
        + Ajouter une catégorie
    </a>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Libellé</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($categories)): ?>
                <tr>
                    <td colspan="3" style="text-align:center; padding: 20px;">
                        Aucune catégorie trouvée.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($categories as $c): ?>
                    <tr>
                        <td><?= $c['id'] ?></td>
                        <td><?= htmlspecialchars($c['libelle']) ?></td>
                        <td>
                            <a href="modifier.php?id=<?= $c['id'] ?>"
                               class="btn btn-warning">✏️ Modifier</a>
                            <a href="supprimer.php?id=<?= $c['id'] ?>"
                               class="btn btn-danger"
                               onclick="return confirm('Supprimer cette catégorie ?')">
                               🗑️ Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>