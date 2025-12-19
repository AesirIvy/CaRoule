<?php

class Database {
    private $host = 'localhost';
    private $db_name = 'forum_db';
    private $user = 'root';
    private $password = '';
    private $conn;

    public function connect() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                'mysql:host=' . $this->host . ';dbname=' . $this->db_name . ';charset=utf8mb4',
                $this->user,
                $this->password,
                array(
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                )
            );
        } catch(PDOException $e) {
            die('
                <div style="background-color: #ffebee; border: 1px solid #d32f2f; padding: 20px; margin: 20px; border-radius: 4px; font-family: Arial;">
                    <h2 style="color: #d32f2f; margin-top: 0;">Erreur de connexion à la base de données</h2>
                    <p><strong>Message:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>
                    <p><strong>Assurez-vous que:</strong></p>
                    <ul>
                        <li>MySQL/MariaDB est en cours d\'exécution</li>
                        <li>La base de données "' . $this->db_name . '" existe</li>
                        <li>Les identifiants sont corrects (user: ' . $this->user . ')</li>
                    </ul>
                    <p><strong>Pour créer la base de données, exécutez:</strong></p>
                    <code>mysql -u root -e "CREATE DATABASE IF NOT EXISTS ' . $this->db_name . ';"</code>
                </div>
            ');
        }

        return $this->conn;
    }
}
