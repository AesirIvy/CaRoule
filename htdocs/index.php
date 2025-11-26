<?php
$request = $_SERVER["REQUEST_URI"];
$path = parse_url($request, PHP_URL_PATH);
$segments = explode("/", trim($path, "/"));

switch($segments[0] ?? "") {
	case "account":
		require "app/controller/Account.php";

		$controller = new AccountManager();
		$action = $segments[1];

		if ($_SERVER['REQUEST_METHOD'] === "POST")
		{
			switch ($action) {
				case "modify":
					$controller->modify_account_info($_POST["field"], $_POST["datum"]);
					break;
			}
		}

		break;

	case "auth":
		require "app/controller/Auth.php";

		$controller = new AuthController();
		$action = $segments[1] ?? "login";

		if ($_SERVER["REQUEST_METHOD"] === "POST")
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

	case "page":
		include "app/view/page/{$segments[1]}";
		break;

	case "message":
		require "app/controller/Message.php";

		$controller = new MessagingService();
		$action = $segments[1];

		if ($_SERVER["REQUEST_METHOD"] === "GET")
		{
			switch ($action) {
				case "populate":
					echo $controller->populate();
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
		require "app/controller/Session.php";

		$controller = new SessionManager();
		$action = $segments[1];

		if ($_SERVER["REQUEST_METHOD"] === "POST")
		{
			switch ($action) {
				case "chat":
					$controller->update_chat($_POST["chat_id"], $_POST["chat_username"]);
					break;
			}
		}

	default:
		include "app/view/page/home.php";
}
