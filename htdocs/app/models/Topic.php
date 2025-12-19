<?php

class Topic {
    private $conn;
    private $table = 'Topic_Forum';

    public $id_Topic;
    public $title;
    public $email;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Récupérer tous les sujets
    public function getAll() {
        $query = 'SELECT t.id_Topic, t.title, t.email, t.created_at, u.username
                  FROM ' . $this->table . ' t
                  JOIN User u ON t.email = u.email
                  ORDER BY t.created_at DESC';

        $result = $this->conn->query($query);
        return $result->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer un sujet par ID
    public function getById($id) {
        $query = 'SELECT t.id_Topic, t.title, t.email, t.created_at, u.username
                  FROM ' . $this->table . ' t
                  JOIN User u ON t.email = u.email
                  WHERE t.id_Topic = :id';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Créer un nouveau sujet
    public function create($title, $email) {
        $query = 'INSERT INTO ' . $this->table . ' (title, email, created_at)
                  VALUES (:title, :email, NOW())';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':email', $email);

        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Supprimer un sujet
    public function delete($id) {
        $query = 'DELETE FROM ' . $this->table . ' WHERE id_Topic = :id';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}
