<?php

require_once __DIR__ . '/../config/Database.php';

class Auteur
{
    private PDO $db;

    public function __construct()
    {
        $database   = new Database();
        $this->db   = $database->getConnexion();
    }

    // -------------------------------------------------------
    // CREATE — Ajouter un auteur
    // -------------------------------------------------------
    public function ajouter(string $nom, string $prenom, string $nationalite): bool
    {
        $sql = "INSERT INTO auteurs (nom, prenom, nationalite)
                VALUES (:nom, :prenom, :nationalite)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nom'         => $nom,
            ':prenom'      => $prenom,
            ':nationalite' => $nationalite
        ]);
    }


    public function getTous(): array
    {
        $sql  = "SELECT * FROM auteurs ORDER BY nom ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }


    public function getById(int $id): array|false
    {
        $sql  = "SELECT * FROM auteurs WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }


    public function modifier(int $id, string $nom, string $prenom, string $nationalite): bool
    {
        $sql = "UPDATE auteurs
                SET nom = :nom, prenom = :prenom, nationalite = :nationalite
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id'          => $id,
            ':nom'         => $nom,
            ':prenom'      => $prenom,
            ':nationalite' => $nationalite
        ]);
    }


    public function supprimer(int $id): bool
    {
        $sql  = "DELETE FROM auteurs WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}