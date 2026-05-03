<?php
require_once __DIR__ . '/../classes/Livre.php';
require_once __DIR__ . '/../classes/Auteur.php';
require_once __DIR__ . '/../classes/Categorie.php';

$message    = '';
$auteur     = new Auteur();
$categorie  = new Categorie();
$auteurs    = $auteur->getTous();
$categories = $categorie->getTous();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre        = trim($_POST['titre']);
    $isbn         = trim($_POST['isbn']);
    $annee        = (int)$_POST['annee'];
    $quantite     = (int)$_POST['quantite'];
    $auteur_id    = (int)$_POST['auteur_id'];
    $categorie_id = (int)$_POST['categorie_id'];

    if (!empty($titre) && !empty($isbn) && $annee > 0
        && $quantite > 0 && $auteur_id > 0 && $categorie_id > 0) {

        $livre = new Livre();
        if ($livre->ajouter($titre, $isbn, $annee, $quantite, $auteur_id, $categorie_id)) {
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
    <title>Ajouter un Livre</title>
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
    <h1>📖 Ajouter un Livre</h1>

    <?= $message ?>

    <div class="form-card">
        <form method="POST">

            <div class="form-group">
                <label>Titre</label>
                <input type="text" name="titre" placeholder="Titre du livre">
            </div>

            <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn" placeholder="ISBN du livre">
            </div>

            <div class="form-group">
                <label>Année de publication</label>
                <input type="number" name="annee" placeholder="Ex: 2023" min="1000" max="2100">
            </div>

            <div class="form-group">
                <label>Quantité</label>
                <input type="number" name="quantite" placeholder="Quantité disponible" min="1">
            </div>

            <div class="form-group">
                <label>Auteur</label>
                <select name="auteur_id">
                    <option value="">-- Choisir un auteur --</option>
                    <?php foreach ($auteurs as $a): ?>
                        <option value="<?= $a['id'] ?>">
                            <?= htmlspecialchars($a['prenom']) ?>
                            <?= htmlspecialchars($a['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Catégorie</label>
                <select name="categorie_id">
                    <option value="">-- Choisir une catégorie --</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>">
                            <?= htmlspecialchars($c['libelle']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-success">✅ Enregistrer</button>
            <a href="liste.php" class="btn btn-primary">↩️ Retour</a>

        </form>
    </div>
</div>

</body>
</html>