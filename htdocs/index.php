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
				case "chat":
					$controller->update_chat();
					break;
			}
		}
        break;

<<<<<<< HEAD
		case "search":
			require "app/controller/SearchController.php";
			$controller = new SearchController();
			match ($segments[1] ?? "results") {
				"results" => $controller->results()
			};
			break;		
=======

case "search":
	require "app/controller/SearchController.php";
	$controller = new SearchController();
	match ($segments[1] ?? "results") {
		"results" => $controller->results()
	};
	break;

		
>>>>>>> 51eb4cf (commit)
		
	case "recherche":
		include "app/view/recherche.php";
		break;

		break;

	case "":
	case "index.php":
		include "app/view/home.php";
		break;

	default:
		include "error/404.php";
}
