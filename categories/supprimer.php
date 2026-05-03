<?php
require_once __DIR__ . '/../classes/Categorie.php';

$id        = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$categorie = new Categorie();

if ($id > 0) {
    $categorie->supprimer($id);
}

header('Location: liste.php');
exit;