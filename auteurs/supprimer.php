<?php
require_once __DIR__ . '/../classes/Auteur.php';

$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$auteur = new Auteur();

if ($id > 0) {
    $auteur->supprimer($id);
}

header('Location: liste.php');
exit;