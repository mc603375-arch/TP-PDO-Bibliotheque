<?php

require_once __DIR__ . '/../config/Database.php';

class Livre
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnexion();
    }
    public function ajouter(string $titre, string $isbn, int $annee,
                            int $quantite, int $auteur_id, int $categorie_id): bool
    {
        $sql = "INSERT INTO livres (titre, isbn, annee, quantite, auteur_id, categorie_id)
                VALUES (:titre, :isbn, :annee, :quantite, :auteur_id, :categorie_id)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':titre'        => $titre,
            ':isbn'         => $isbn,
            ':annee'        => $annee,
            ':quantite'     => $quantite,
            ':auteur_id'    => $auteur_id,
            ':categorie_id' => $categorie_id
        ]);
    }

    public function getTous(): array
    {
        $sql = "SELECT livres.*,
                       auteurs.nom AS auteur_nom,
                       auteurs.prenom AS auteur_prenom,
                       categories.libelle AS categorie_libelle
                FROM livres
                JOIN auteurs    ON livres.auteur_id    = auteurs.id
                JOIN categories ON livres.categorie_id = categories.id
                ORDER BY livres.titre ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false
    {
        $sql = "SELECT * FROM livres WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }


    public function modifier(int $id, string $titre, string $isbn, int $annee,
                             int $quantite, int $auteur_id, int $categorie_id): bool
    {
        $sql = "UPDATE livres
                SET titre = :titre, isbn = :isbn, annee = :annee,
                    quantite = :quantite, auteur_id = :auteur_id,
                    categorie_id = :categorie_id
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id'           => $id,
            ':titre'        => $titre,
            ':isbn'         => $isbn,
            ':annee'        => $annee,
            ':quantite'     => $quantite,
            ':auteur_id'    => $auteur_id,
            ':categorie_id' => $categorie_id
        ]);
    }


    public function supprimer(int $id): bool
    {
        $sql  = "DELETE FROM livres WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}