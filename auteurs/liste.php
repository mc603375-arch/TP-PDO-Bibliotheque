<?php
require_once __DIR__ . '/../classes/Auteur.php';

$auteur  = new Auteur();
$auteurs = $auteur->getTous();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Auteurs</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav>
    <a href="../index.php" class="logo"> Bibliothèque</a>
    <ul>
        <li><a href="../auteurs/liste.php">Auteurs</a></li>
        <li><a href="../categories/liste.php">Catégories</a></li>
        <li><a href="../livres/liste.php">Livres</a></li>
    </ul>
</nav>

<div class="container">
    <h1>✍️ Liste des Auteurs</h1>

    <a href="ajouter.php" class="btn btn-primary" style="margin-bottom: 20px;">
        + Ajouter un auteur
    </a>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Nationalité</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($auteurs)): ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding: 20px;">
                        Aucun auteur trouvé.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($auteurs as $a): ?>
                    <tr>
                        <td><?= $a['id'] ?></td>
                        <td><?= htmlspecialchars($a['nom']) ?></td>
                        <td><?= htmlspecialchars($a['prenom']) ?></td>
                        <td><?= htmlspecialchars($a['nationalite']) ?></td>
                        <td>
                            <a href="modifier.php?id=<?= $a['id'] ?>"
                               class="btn btn-warning">✏️ Modifier</a>
                            <a href="supprimer.php?id=<?= $a['id'] ?>"
                               class="btn btn-danger"
                               onclick="return confirm('Supprimer cet auteur ?')">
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