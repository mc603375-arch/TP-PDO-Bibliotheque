<?php
require_once __DIR__ . '/../classes/Categorie.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = trim($_POST['libelle']);

    if (!empty($libelle)) {
        $categorie = new Categorie();
        if ($categorie->ajouter($libelle)) {
            header('Location: liste.php');
            exit;
        } else {
            $message = '<div class="alert alert-danger">❌ Erreur lors de l\'ajout.</div>';
        }
    } else {
        $message = '<div class="alert alert-danger">❌ Le libellé est obligatoire.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une Catégorie</title>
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
    <h1>🏷️ Ajouter une Catégorie</h1>

    <?= $message ?>

    <div class="form-card">
        <form method="POST">

            <div class="form-group">
                <label>Libellé</label>
                <input type="text" name="libelle" placeholder="Nom de la catégorie">
            </div>

            <button type="submit" class="btn btn-success">✅ Enregistrer</button>
            <a href="liste.php" class="btn btn-primary">↩️ Retour</a>

        </form>
    </div>
</div>

</body>
</html>