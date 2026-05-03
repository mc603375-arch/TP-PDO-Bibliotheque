<?php
require_once __DIR__ . '/../classes/Categorie.php';

$categorie = new Categorie();
$message   = '';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$c  = $categorie->getById($id);

if (!$c) {
    header('Location: liste.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = trim($_POST['libelle']);

    if (!empty($libelle)) {
        if ($categorie->modifier($id, $libelle)) {
            header('Location: liste.php');
            exit;
        } else {
            $message = '<div class="alert alert-danger">❌ Erreur lors de la modification.</div>';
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
    <title>Modifier une Catégorie</title>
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
    <h1>✏️ Modifier une Catégorie</h1>

    <?= $message ?>

    <div class="form-card">
        <form method="POST">

            <div class="form-group">
                <label>Libellé</label>
                <input type="text" name="libelle"
                       value="<?= htmlspecialchars($c['libelle']) ?>">
            </div>

            <button type="submit" class="btn btn-success">✅ Enregistrer</button>
            <a href="liste.php" class="btn btn-primary">↩️ Retour</a>

        </form>
    </div>
</div>

</body>
</html>