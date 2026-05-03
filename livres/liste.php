<?php
require_once __DIR__ . '/../classes/Livre.php';

$livre  = new Livre();
$livres = $livre->getTous();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Livres</title>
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
    <h1>📖 Liste des Livres</h1>

    <a href="ajouter.php" class="btn btn-primary" style="margin-bottom: 20px;">
        + Ajouter un livre
    </a>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Titre</th>
                <th>ISBN</th>
                <th>Année</th>
                <th>Quantité</th>
                <th>Auteur</th>
                <th>Catégorie</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($livres)): ?>
                <tr>
                    <td colspan="8" style="text-align:center; padding: 20px;">
                        Aucun livre trouvé.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($livres as $l): ?>
                    <tr>
                        <td><?= $l['id'] ?></td>
                        <td><?= htmlspecialchars($l['titre']) ?></td>
                        <td><?= htmlspecialchars($l['isbn']) ?></td>
                        <td><?= $l['annee'] ?></td>
                        <td><?= $l['quantite'] ?></td>
                        <td>
                            <?= htmlspecialchars($l['auteur_prenom']) ?>
                            <?= htmlspecialchars($l['auteur_nom']) ?>
                        </td>
                        <td><?= htmlspecialchars($l['categorie_libelle']) ?></td>
                        <td>
                            <a href="modifier.php?id=<?= $l['id'] ?>"
                               class="btn btn-warning">✏️ Modifier</a>
                            <a href="supprimer.php?id=<?= $l['id'] ?>"
                               class="btn btn-danger"
                               onclick="return confirm('Supprimer ce livre ?')">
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