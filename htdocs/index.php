<?php
$request = $_SERVER["REQUEST_URI"];
$path = parse_url($request, PHP_URL_PATH);
$segments = explode("/", trim($path, "/"));

switch($segments[0] ?? "") {
	case "advert":
		require "app/controller/Advert.php";
		$controller = new Advert();
		$action = $segments[1];

		if ($_SERVER["REQUEST_METHOD"] === "POST") {
			switch ($action) {
				case "add":
					$controller->add();
			}
		}

	case "auth":
		require "app/controller/Auth.php";

		$controller = new AuthController();
		$action = $segments[1] ?? "login";

		if ($_SERVER["REQUEST_METHOD"] === "GET") {
			switch ($_GET["action"]) {
				case "reset_password":
					$controller->reset_password();
					break;
				case "send_code":
					$controller->send_code();
					break;
			}
		}

		else if ($_SERVER["REQUEST_METHOD"] === "POST") {
			switch ($action) {
				case "check_code":
					$controller->check_code();
					break;
				case "update_password":
					$controller->update_password();
					break;
				case "login":
					$controller->login();
					break;
				case "logout":
					$controller->logout();
					break;
			}
		}

		break;

	case "message":
		require "app/controller/Message.php";

		$controller = new MessagingService();
		$action = $segments[1];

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
				case "chat":
					$controller->update_chat();
					break;
			}
		}
		break;

	case "":
	case "index.php":
		include "app/view/home.php";
		break;

	default:
		include "error/404.php";
}
