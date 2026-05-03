<?php
require_once __DIR__ . '/config/Database.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav>
    <a href="index.php" class="logo">📚 Bibliothèque</a>
    <ul>
        <li><a href="auteurs/liste.php">Auteurs</a></li>
        <li><a href="categories/liste.php">Catégories</a></li>
        <li><a href="livres/liste.php">Livres</a></li>
    </ul>
</nav>

<!-- CONTENU -->
<div class="container">
    <h1>Bienvenue dans la Bibliothèque</h1>

    <div class="cards">

        <a href="auteurs/liste.php" class="card">
            <div class="icon">✍️</div>
            <h2>Auteurs</h2>
            <p>Gérer les auteurs de la bibliothèque</p>
        </a>

        <a href="categories/liste.php" class="card">
            <div class="icon">🏷️</div>
            <h2>Catégories</h2>
            <p>Gérer les catégories de livres</p>
        </a>

        <a href="livres/liste.php" class="card">
            <div class="icon">📖</div>
            <h2>Livres</h2>
            <p>Gérer les livres de la bibliothèque</p>
        </a>

    </div>
</div>

</body>
</html>

