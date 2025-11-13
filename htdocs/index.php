<?php
$request = $_SERVER["REQUEST_URI"];
$path = parse_url($request, PHP_URL_PATH);
$segments = explode("/", trim($path, "/"));

switch($segments[0] ?? "") {
	case "auth":
		require "app/controller/Auth.php";

		$controller = new AuthController();
		$action = $segments[1] ?? "login";

		if ($_SERVER["REQUEST_METHOD"] === "POST") {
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

	case "page":
		include "app/view/page/" . $segments[1];
		break;

	case "message":
		require "app/controller/Message.php";

		$controller = new MessagingService();
		$action = $segments[1];

		if ($_SERVER["REQUEST_METHOD"] === "POST") {
			switch ($action) {
				case "add":
					$controller->add($_POST["text"]);
					break;
				case "populate":
					$controller->populate($_POST["chat_id"], $_POST["chat_username"]);
					break;
			}
		}

		break;

	default:
		include "app/view/page/home.php";
}
?>