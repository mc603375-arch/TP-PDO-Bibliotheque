<?php
require_once __DIR__ . '/../classes/Auteur.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom         = trim($_POST['nom']);
    $prenom      = trim($_POST['prenom']);
    $nationalite = trim($_POST['nationalite']);

    if (!empty($nom) && !empty($prenom) && !empty($nationalite)) {
        $auteur = new Auteur();
        if ($auteur->ajouter($nom, $prenom, $nationalite)) {
            header('Location: liste.php');
            exit;
        } else {
            $message = '<div class="alert alert-danger">❌ Erreur lors de l\'ajout.</div>';
        }
    } else {
        $message = '<div class="alert alert-danger">❌ Tous les champs sont obligatoires.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Auteur</title>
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
    <h1>✍️ Ajouter un Auteur</h1>

    <?= $message ?>

    <div class="form-card">
        <form method="POST">

            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom" placeholder="Nom de l'auteur">
            </div>

            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="prenom" placeholder="Prénom de l'auteur">
            </div>

            <div class="form-group">
                <label>Nationalité</label>
                <input type="text" name="nationalite" placeholder="Nationalité">
            </div>

            <button type="submit" class="btn btn-success">✅ Enregistrer</button>
            <a href="liste.php" class="btn btn-primary">↩️ Retour</a>

        </form>
    </div>
</div>

</body>
</html>