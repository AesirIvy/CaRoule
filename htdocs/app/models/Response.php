<?php

class Response {
    private $conn;
    private $table = 'Response_Forum';

    public $id_Response_Forum;
    public $content;
    public $id_Topic;
    public $email;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Récupérer toutes les réponses d'un sujet
    public function getByTopic($id_Topic) {
        $query = 'SELECT r.id_Response_Forum, r.content, r.email, r.created_at, u.username
                  FROM ' . $this->table . ' r
                  JOIN User u ON r.email = u.email
                  WHERE r.id_Topic = :id_Topic
                  ORDER BY r.created_at ASC';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_Topic', $id_Topic);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Créer une nouvelle réponse
    public function create($content, $id_Topic, $email) {
        $query = 'INSERT INTO ' . $this->table . ' (content, id_Topic, email, created_at)
                  VALUES (:content, :id_Topic, :email, NOW())';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':id_Topic', $id_Topic);
        $stmt->bindParam(':email', $email);

        return $stmt->execute();
    }

    // Supprimer une réponse
    public function delete($id) {
        $query = 'DELETE FROM ' . $this->table . ' WHERE id_Response_Forum = :id';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}
