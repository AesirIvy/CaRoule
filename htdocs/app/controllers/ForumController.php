<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Topic.php';
require_once __DIR__ . '/../models/Response.php';

class ForumController {
    private $db;
    private $topic;
    private $response;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->topic = new Topic($this->db);
        $this->response = new Response($this->db);
    }

    // Afficher tous les sujets
    public function index() {
        $topics = $this->topic->getAll();
        return $topics;
    }

    // Afficher un sujet avec ses réponses
    public function show($id_Topic) {
        $topic = $this->topic->getById($id_Topic);
        $responses = $this->response->getByTopic($id_Topic);
        
        return [
            'topic' => $topic,
            'responses' => $responses
        ];
    }

    // Créer un nouveau sujet
    public function createTopic($title, $email) {
        if(empty($title) || empty($email)) {
            return ['success' => false, 'message' => 'Le titre et l\'email sont obligatoires'];
        }

        $id = $this->topic->create($title, $email);
        
        if($id) {
            return ['success' => true, 'message' => 'Sujet créé avec succès', 'id' => $id];
        }
        return ['success' => false, 'message' => 'Erreur lors de la création du sujet'];
    }

    // Ajouter une réponse
    public function addResponse($content, $id_Topic, $email) {
        if(empty($content) || empty($id_Topic) || empty($email)) {
            return ['success' => false, 'message' => 'Le contenu, le sujet et l\'email sont obligatoires'];
        }

        if($this->response->create($content, $id_Topic, $email)) {
            return ['success' => true, 'message' => 'Réponse ajoutée avec succès'];
        }
        return ['success' => false, 'message' => 'Erreur lors de l\'ajout de la réponse'];
    }

    // Supprimer un sujet
    public function deleteTopic($id) {
        if($this->topic->delete($id)) {
            return ['success' => true, 'message' => 'Sujet supprimé avec succès'];
        }
        return ['success' => false, 'message' => 'Erreur lors de la suppression'];
    }

    // Supprimer une réponse
    public function deleteResponse($id) {
        if($this->response->delete($id)) {
            return ['success' => true, 'message' => 'Réponse supprimée avec succès'];
        }
        return ['success' => false, 'message' => 'Erreur lors de la suppression'];
    }
}
