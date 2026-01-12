<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/controller/ForumController.php";

$action = isset($_GET['action']) ? $_GET['action'] : 'index';
$controller = new ForumController();
$current_email = isset($_SESSION['email']) ? $_SESSION['email'] : null; // À adapter selon votre système d'authentification
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum | Ça Roule</title>
    <link rel="stylesheet" href="/source/style/header.css">
    <link rel="stylesheet" href="/source/style/footer.css">
    <link rel="stylesheet" href="/source/style/forum.css">
    <style>
        :root {
            --back-color: #f5f5f5;
            --front-color: #333;
            --front-color-highlight: #fff;
            --red: #e74c3c;
            --red-highlight: #c0392b;
        }
    </style>
</head>
<body>
    <?php include rpath("/source/hypertext/header.html") ?>

    <main class="container">
        <?php
        switch($action) {
            case 'index':
                $topics = $controller->index();
                include rpath("/source/hypertext/views/forum_list.php");
                break;

            case 'show':
                if(isset($_GET['id'])) {
                    $data = $controller->show($_GET['id']);
                    if($data) {
                        include rpath("/source/hypertext/views/forum_detail.php");
                    } else {
                        echo '<div class="error">Topic non trouvé</div>';
                    }
                } else {
                    header('Location: /app/view/forum.php?action=index');
                }
                break;

            case 'createTopic':
                if($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
                    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
                    
                    $result = $controller->createTopic($title, $email);
                    
                    if($result['success']) {
                        header('Location: /app/view/forum.php?action=show&id=' . $result['id']);
                        exit;
                    } else {
                        $error = $result['message'];
                    }
                }
                include rpath("/source/hypertext/views/create_topic.php");
                break;

            case 'addResponse':
                if($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $content = isset($_POST['content']) ? trim($_POST['content']) : '';
                    $id_Topic = isset($_POST['id_Topic']) ? (int)$_POST['id_Topic'] : '';
                    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
                    
                    $result = $controller->addResponse($content, $id_Topic, $email);
                    
                    if($result['success']) {
                        header('Location: /app/view/forum.php?action=show&id=' . $id_Topic);
                        exit;
                    } else {
                        $error = $result['message'];
                        $data = $controller->show($id_Topic);
                        include rpath("/source/hypertext/views/forum_detail.php");
                    }
                }
                break;

            case 'deleteTopic':
                if(isset($_GET['id'])) {
                    $result = $controller->deleteTopic($_GET['id']);
                    header('Location: /app/view/forum.php?action=index');
                    exit;
                }
                break;

            case 'deleteResponse':
                if(isset($_GET['id']) && isset($_GET['topic_id'])) {
                    $result = $controller->deleteResponse($_GET['id']);
                    header('Location: /app/view/forum.php?action=show&id=' . $_GET['topic_id']);
                    exit;
                }
                break;

            default:
                header('Location: /app/view/forum.php?action=index');
                break;
        }
        ?>
    </main>

    <?php include rpath("/source/hypertext/footer.html") ?>
    <script async src="/source/script/forum.js"></script>
</body>
</html>
