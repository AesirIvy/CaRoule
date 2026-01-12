<?php

class ForumModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // ========== TOPICS ==========

    /**
     * Récupère tous les topics du forum
     */
    public function getAllTopics() {
        $query = "SELECT t.id_Topic, t.title, t.email, t.created_at, u.username,
                  COUNT(r.id_Response_Forum) as response_count
                  FROM Topic_Forum t
                  JOIN User u ON t.email = u.email
                  LEFT JOIN Response_Forum r ON t.id_Topic = r.id_Topic
                  GROUP BY t.id_Topic
                  ORDER BY t.created_at DESC";
        
        return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère un topic spécifique avec ses réponses
     */
    public function getTopicWithResponses($id_Topic) {
        // Récupérer le topic
        $query = "SELECT t.id_Topic, t.title, t.email, t.created_at, u.username
                  FROM Topic_Forum t
                  JOIN User u ON t.email = u.email
                  WHERE t.id_Topic = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id_Topic]);
        $topic = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$topic) {
            return null;
        }

        // Récupérer les réponses
        $query = "SELECT r.id_Response_Forum, r.content, r.email, r.created_at, u.username
                  FROM Response_Forum r
                  JOIN User u ON r.email = u.email
                  WHERE r.id_Topic = :id
                  ORDER BY r.created_at ASC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id_Topic]);
        $topic['responses'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $topic;
    }

    /**
     * Crée un nouveau topic
     */
    public function createTopic($title, $email) {
        if (empty($title) || empty($email)) {
            return [
                'success' => false,
                'message' => 'Le titre et l\'email sont obligatoires'
            ];
        }

        // Vérifier que l'utilisateur existe
        $query = "SELECT email FROM User WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':email' => $email]);
        
        if (!$stmt->fetch()) {
            return [
                'success' => false,
                'message' => 'Utilisateur non trouvé'
            ];
        }

        // Créer le topic
        $query = "INSERT INTO Topic_Forum (title, email) VALUES (:title, :email)";
        $stmt = $this->db->prepare($query);
        
        if ($stmt->execute([':title' => $title, ':email' => $email])) {
            return [
                'success' => true,
                'id' => $this->db->lastInsertId(),
                'message' => 'Topic créé avec succès'
            ];
        }

        return [
            'success' => false,
            'message' => 'Erreur lors de la création du topic'
        ];
    }

    /**
     * Supprime un topic
     */
    public function deleteTopic($id_Topic) {
        $query = "DELETE FROM Topic_Forum WHERE id_Topic = :id";
        $stmt = $this->db->prepare($query);
        
        if ($stmt->execute([':id' => $id_Topic])) {
            return [
                'success' => true,
                'message' => 'Topic supprimé avec succès'
            ];
        }

        return [
            'success' => false,
            'message' => 'Erreur lors de la suppression du topic'
        ];
    }

    // ========== RESPONSES ==========

    /**
     * Ajoute une réponse à un topic
     */
    public function addResponse($content, $id_Topic, $email) {
        if (empty($content) || empty($id_Topic) || empty($email)) {
            return [
                'success' => false,
                'message' => 'Tous les champs sont obligatoires'
            ];
        }

        // Vérifier que le topic existe
        $query = "SELECT id_Topic FROM Topic_Forum WHERE id_Topic = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id_Topic]);
        
        if (!$stmt->fetch()) {
            return [
                'success' => false,
                'message' => 'Topic non trouvé'
            ];
        }

        // Vérifier que l'utilisateur existe
        $query = "SELECT email FROM User WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':email' => $email]);
        
        if (!$stmt->fetch()) {
            return [
                'success' => false,
                'message' => 'Utilisateur non trouvé'
            ];
        }

        // Créer la réponse
        $query = "INSERT INTO Response_Forum (content, id_Topic, email) 
                  VALUES (:content, :id_Topic, :email)";
        $stmt = $this->db->prepare($query);
        
        if ($stmt->execute([
            ':content' => $content,
            ':id_Topic' => $id_Topic,
            ':email' => $email
        ])) {
            return [
                'success' => true,
                'id' => $this->db->lastInsertId(),
                'message' => 'Réponse ajoutée avec succès'
            ];
        }

        return [
            'success' => false,
            'message' => 'Erreur lors de l\'ajout de la réponse'
        ];
    }

    /**
     * Supprime une réponse
     */
    public function deleteResponse($id_Response) {
        // Récupérer le topic_id avant de supprimer
        $query = "SELECT id_Topic FROM Response_Forum WHERE id_Response_Forum = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id_Response]);
        $response = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$response) {
            return [
                'success' => false,
                'message' => 'Réponse non trouvée',
                'topic_id' => null
            ];
        }

        // Supprimer la réponse
        $query = "DELETE FROM Response_Forum WHERE id_Response_Forum = :id";
        $stmt = $this->db->prepare($query);
        
        if ($stmt->execute([':id' => $id_Response])) {
            return [
                'success' => true,
                'topic_id' => $response['id_Topic'],
                'message' => 'Réponse supprimée avec succès'
            ];
        }

        return [
            'success' => false,
            'topic_id' => $response['id_Topic'],
            'message' => 'Erreur lors de la suppression de la réponse'
        ];
    }

    /**
     * Vérifier si un utilisateur est le propriétaire du topic
     */
    public function isTopicOwner($id_Topic, $email) {
        $query = "SELECT email FROM Topic_Forum WHERE id_Topic = :id AND email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id_Topic, ':email' => $email]);
        
        return (bool) $stmt->fetch();
    }

    /**
     * Vérifier si un utilisateur est le propriétaire d'une réponse
     */
    public function isResponseOwner($id_Response, $email) {
        $query = "SELECT email FROM Response_Forum WHERE id_Response_Forum = :id AND email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id_Response, ':email' => $email]);
        
        return (bool) $stmt->fetch();
    }
}
