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
				case "pp":
					$controller->pp();
					break;
			}
		}

		break;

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

	case "page":
		$page = $segments[1];
		switch ($page) {
			case "forum":
				include "app/controller/Forum.php";
				break;
		}
		break;

	case "":
	case "index.php":
		include "app/view/home.php";
		break;

	default:
		include "error/404.php";
}
