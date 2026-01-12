<?php

class DatabaseManager {
    private $connection;
    private $host = 'localhost';
    private $db_name = 'ca_roule';
    private $username = 'root';
    private $password = '';

    public function __construct($table = null) {
        try {
            // Première connexion sans spécifier la BD
            $pdo = new PDO(
                "mysql:host=" . $this->host,
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

            // Créer la base de données si elle n'existe pas
            $pdo->exec("CREATE DATABASE IF NOT EXISTS " . $this->db_name);

            // Maintenant se connecter à la BD
            $this->connection = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

            // Créer les tables si elles n'existent pas
            $this->createTablesIfNotExist();

        } catch (PDOException $e) {
            die("Erreur de connexion à la base de données : " . $e->getMessage());
        }
    }

    /**
     * Crée les tables si elles n'existent pas
     */
    private function createTablesIfNotExist() {
        try {
            // Créer la table User
            $this->connection->exec("
                CREATE TABLE IF NOT EXISTS User (
                    email VARCHAR(256) PRIMARY KEY,
                    username VARCHAR(64) NOT NULL,
                    password VARCHAR(256) NOT NULL,
                    is_admin BOOLEAN DEFAULT FALSE,
                    is_company BOOLEAN DEFAULT FALSE
                )
            ");

            // Créer la table Topic_Forum
            $this->connection->exec("
                CREATE TABLE IF NOT EXISTS Topic_Forum (
                    id_Topic INT PRIMARY KEY AUTO_INCREMENT,
                    title VARCHAR(256) NOT NULL,
                    email VARCHAR(256) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (email) REFERENCES User(email) ON DELETE CASCADE
                )
            ");

            // Créer la table Response_Forum
            $this->connection->exec("
                CREATE TABLE IF NOT EXISTS Response_Forum (
                    id_Response_Forum INT PRIMARY KEY AUTO_INCREMENT,
                    content TEXT NOT NULL,
                    id_Topic INT NOT NULL,
                    email VARCHAR(256) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (id_Topic) REFERENCES Topic_Forum(id_Topic) ON DELETE CASCADE,
                    FOREIGN KEY (email) REFERENCES User(email) ON DELETE CASCADE
                )
            ");

            // Insérer un utilisateur test si la table est vide
            $check = $this->connection->query("SELECT COUNT(*) as count FROM User");
            $result = $check->fetch();
            
            if ($result['count'] == 0) {
                $this->connection->exec("
                    INSERT INTO User (email, username, password, is_admin, is_company) 
                    VALUES ('test@example.com', 'Test User', 'password123', FALSE, FALSE)
                ");
            }
        } catch (PDOException $e) {
            // Les tables existent déjà, pas de problème
        }
    }

    /**
     * Récupère la connexion PDO
     */
    public function getConnection() {
        return $this->connection;
    }

    /**
     * Exécute une requête SQL
     */
    public function query($sql) {
        return $this->connection->query($sql);
    }

    /**
     * Prépare une requête SQL
     */
    public function prepare($sql) {
        return $this->connection->prepare($sql);
    }

    /**
     * Ferme la connexion
     */
    public function close() {
        $this->connection = null;
    }
}
