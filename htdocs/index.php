<?php
require_once __DIR__ . "/app/helpers/helper.php";
require_once rpath("/app/controllers/PageController.php");
require_once rpath("/app/controllers/AuthController.php");
require_once rpath("/app/controllers/SessionController.php");
require_once rpath("/app/models/MessageModel.php");
require_once rpath("/app/controllers/AccountController.php");

$request = $_SERVER["REQUEST_URI"];
$path = parse_url($request, PHP_URL_PATH);
$segments = explode("/", trim($path, "/"));

$pageController = new PageController();

switch($segments[0] ?? "") {
        case "":
        case "home":
                $pageController->home();
                break;

        case "account":
                if ($_SERVER['REQUEST_METHOD'] === "GET") {
                        $pageController->account();
                        break;
                }

                $controller = new AccountController();
                $action = $segments[1] ?? "";

                if ($_SERVER['REQUEST_METHOD'] === "POST")
                {
                        switch ($action) {
                                case "modify":
                                        $controller->modify($_POST["field"], $_POST["datum"]);
                                        break;
                                case "pp":
                                        $controller->updateProfilePicture();
                                        break;
                        }
                }

                break;

        case "auth":
                $controller = new AuthController();

                $action = $segments[1] ?? "login";

                if ($_SERVER["REQUEST_METHOD"] === "GET") {
                        if ($action === "register") {
                                $pageController->registration();
                        }
                }
                else if ($_SERVER["REQUEST_METHOD"] === "POST")
                {
                        switch ($action) {
                                case "login":
                                        $controller->login();
                                        break;
                                case "logout":
                                        $controller->logout();
                                        break;
                                case "register":
                                        $controller->register();
                                        break;
                        }
                }

                break;

        case "message":
                $controller = new MessagingService();
                $action = $segments[1] ?? "";

                if ($_SERVER["REQUEST_METHOD"] === "GET")
                {
                        switch ($action) {
                                case "getLastMsgTimestamp":
                                        echo $controller->get_last_msg_timestamp();
                                        break;
                        }
                }
                else if ($_SERVER["REQUEST_METHOD"] === "POST")
                {
                        switch ($action) {
                                case "add":
                                        $controller->add();
                                        break;
                        }
                }

                break;

        case "session":
                $controller = new SessionManager();
                $action = $segments[1] ?? "";

                if ($_SERVER["REQUEST_METHOD"] === "POST")
                {
                        switch ($action) {
                                case "chat":
                                        $controller->update_chat($_POST["chat_id"], $_POST["chat_username"]);
                                        break;
                        }
                }

                break;

        case "messaging":
                $pageController->messaging();
                break;

        case "favorite":
                $pageController->favorite();
                break;

        case "admin":
                $pageController->admin();
                break;

        case "legal-notice":
                $pageController->legalNotice();
                break;

        case "tos":
                $pageController->tos();
                break;

        case "register":
                $pageController->registration();
                break;

        default:
                include rpath("/error/404.html");
}
