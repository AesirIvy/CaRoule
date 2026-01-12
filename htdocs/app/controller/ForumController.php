<?php

require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/model/database.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/model/ForumModel.php";

class ForumController {
    private $model;

    public function __construct() {
        $dbManager = new DatabaseManager("Forum");
        $this->model = new ForumModel($dbManager->getConnection());
    }

    /**
     * Affiche la liste de tous les topics
     */
    public function index() {
        return $this->model->getAllTopics();
    }

    /**
     * Affiche un topic spécifique avec ses réponses
     */
    public function show($id_Topic) {
        return $this->model->getTopicWithResponses($id_Topic);
    }

    /**
     * Crée un nouveau topic
     */
    public function createTopic($title, $email) {
        return $this->model->createTopic($title, $email);
    }

    /**
     * Supprime un topic
     */
    public function deleteTopic($id_Topic) {
        return $this->model->deleteTopic($id_Topic);
    }

    /**
     * Ajoute une réponse à un topic
     */
    public function addResponse($content, $id_Topic, $email) {
        return $this->model->addResponse($content, $id_Topic, $email);
    }

    /**
     * Supprime une réponse
     */
    public function deleteResponse($id_Response) {
        return $this->model->deleteResponse($id_Response);
    }

    /**
     * Vérifie si l'utilisateur est propriétaire du topic
     */
    public function isTopicOwner($id_Topic, $email) {
        return $this->model->isTopicOwner($id_Topic, $email);
    }

    /**
     * Vérifie si l'utilisateur est propriétaire de la réponse
     */
    public function isResponseOwner($id_Response, $email) {
        return $this->model->isResponseOwner($id_Response, $email);
    }
}
