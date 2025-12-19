<?php

require_once 'controllers/ForumController.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'index';

$controller = new ForumController();

switch($action) {
    case 'index':
        $topics = $controller->index();
        include 'views/forum_list.php';
        break;

    case 'show':
        if(isset($_GET['id'])) {
            $data = $controller->show($_GET['id']);
            include 'views/forum_detail.php';
        } else {
            header('Location: ?action=index');
        }
        break;

    case 'createTopic':
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $title = isset($_POST['title']) ? $_POST['title'] : '';
            $email = isset($_POST['email']) ? $_POST['email'] : '';
            
            $result = $controller->createTopic($title, $email);
            
            if($result['success']) {
                header('Location: ?action=show&id=' . $result['id']);
                exit;
            } else {
                echo "Erreur: " . htmlspecialchars($result['message']);
            }
        }
        break;

    case 'addResponse':
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $content = isset($_POST['content']) ? $_POST['content'] : '';
            $id_Topic = isset($_POST['id_Topic']) ? $_POST['id_Topic'] : '';
            $email = isset($_POST['email']) ? $_POST['email'] : '';
            
            $result = $controller->addResponse($content, $id_Topic, $email);
            
            if($result['success']) {
                header('Location: ?action=show&id=' . $id_Topic);
                exit;
            } else {
                echo "Erreur: " . htmlspecialchars($result['message']);
            }
        }
        break;

    case 'deleteTopic':
        if(isset($_GET['id'])) {
            $result = $controller->deleteTopic($_GET['id']);
            header('Location: ?action=index');
            exit;
        }
        break;

    case 'deleteResponse':
        if(isset($_GET['id']) && isset($_GET['topic_id'])) {
            $result = $controller->deleteResponse($_GET['id']);
            header('Location: ?action=show&id=' . $_GET['topic_id']);
            exit;
        }
        break;

    default:
        header('Location: ?action=index');
        break;
}
