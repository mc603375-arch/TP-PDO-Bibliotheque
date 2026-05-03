<?php

require_once __DIR__ . '/../config/Database.php';

class Categorie
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnexion();
    }

    public function ajouter(string $libelle): bool
    {
        $sql  = "INSERT INTO categories (libelle) VALUES (:libelle)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':libelle' => $libelle]);
    }

    public function getTous(): array
    {
        $sql  = "SELECT * FROM categories ORDER BY libelle ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false
    {
        $sql  = "SELECT * FROM categories WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function modifier(int $id, string $libelle): bool
    {
        $sql  = "UPDATE categories SET libelle = :libelle WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'      => $id,
            ':libelle' => $libelle
        ]);
    }

    public function supprimer(int $id): bool
    {
        $sql  = "DELETE FROM categories WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}

?>