<?php

class Database
{
    // Connexion à la base de données
    // -------------------------------------------------------
    private string $host     = 'localhost';
    private string $dbname   = 'bibliotheque';
    private string $username = 'root';
    private string $password = '';

    private ?PDO $connexion = null;

    public function getConnexion(): PDO
    {
        if ($this->connexion === null) {
            try {
                $this->connexion = new PDO(
                    "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
                    $this->username,
                    $this->password
                );

                $this->connexion->setAttribute(
                    PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION
                );

                $this->connexion->setAttribute(
                    PDO::ATTR_DEFAULT_FETCH_MODE,
                    PDO::FETCH_ASSOC
                );
            } catch (PDOException $e) {
                die("❌ Erreur de connexion : " . $e->getMessage());
            }
        }
        return $this->connexion;
    }
}
?>