<?php
require_once __DIR__ . '/../classes/Livre.php';

$id    = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$livre = new Livre();

if ($id > 0) {
    $livre->supprimer($id);
}

header('Location: liste.php');
exit;
