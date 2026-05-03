<?php
require_once __DIR__ . '/../classes/Livre.php';
require_once __DIR__ . '/../classes/Auteur.php';
require_once __DIR__ . '/../classes/Categorie.php';

$livreObj   = new Livre();
$auteurObj  = new Auteur();
$catObj     = new Categorie();
$message    = '';

$id         = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$l          = $livreObj->getById($id);
$auteurs    = $auteurObj->getTous();
$categories = $catObj->getTous();

if (!$l) {
    header('Location: liste.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre        = trim($_POST['titre']);
    $isbn         = trim($_POST['isbn']);
    $annee        = (int)$_POST['annee'];
    $quantite     = (int)$_POST['quantite'];
    $auteur_id    = (int)$_POST['auteur_id'];
    $categorie_id = (int)$_POST['categorie_id'];

    if (!empty($titre) && !empty($isbn) && $annee > 0
        && $quantite > 0 && $auteur_id > 0 && $categorie_id > 0) {

        if ($livreObj->modifier($id, $titre, $isbn, $annee, $quantite, $auteur_id, $categorie_id)) {
            header('Location: liste.php');
            exit;
        } else {
            $message = '<div class="alert alert-danger">❌ Erreur lors de la modification.</div>';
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
    <title>Modifier un Livre</title>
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
    <h1>✏️ Modifier un Livre</h1>

    <?= $message ?>

    <div class="form-card">
        <form method="POST">

            <div class="form-group">
                <label>Titre</label>
                <input type="text" name="titre"
                       value="<?= htmlspecialchars($l['titre']) ?>">
            </div>

            <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn"
                       value="<?= htmlspecialchars($l['isbn']) ?>">
            </div>

            <div class="form-group">
                <label>Année de publication</label>
                <input type="number" name="annee"
                       value="<?= $l['annee'] ?>">
            </div>

            <div class="form-group">
                <label>Quantité</label>
                <input type="number" name="quantite"
                       value="<?= $l['quantite'] ?>">
            </div>

            <div class="form-group">
                <label>Auteur</label>
                <select name="auteur_id">
                    <?php foreach ($auteurs as $a): ?>
                        <option value="<?= $a['id'] ?>"
                            <?= $a['id'] == $l['auteur_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a['prenom']) ?>
                            <?= htmlspecialchars($a['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Catégorie</label>
                <select name="categorie_id">
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>"
                            <?= $c['id'] == $l['categorie_id'] ? 'selected' : '' ?>>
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