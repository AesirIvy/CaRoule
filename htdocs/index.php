<?php
$request = $_SERVER["REQUEST_URI"];
$path = parse_url($request, PHP_URL_PATH);
$segments = explode("/", trim($path, "/"));

switch($segments[0] ?? "") {
	case "advert":
	require "app/controller/Advert.php";
	$controller = new Advert();
	match ($segments[1]) {
		"add" => $controller->add()
	};
	break;

	case "auth":
	require "app/controller/Auth.php";
	$controller = new AuthController();
	match ($segments[1]) {
		"reset_password" => $controller->reset_password(),
		"confirmation" => $controller->confirmation(),
		"ask_for_code" => $controller->ask_for_code(),
		"resend_code" => $controller->resend_code(),
		"check_code" => $controller->check_code(),
		"update_password" => $controller->update_password(),
		"login" => $controller->login(),
		"logout" => $controller->logout(),
		"register" => $controller->register(),
		"register_confirmation" => $controller->register("confirmation")
	};
	break;

	case "message":
	require "app/controller/Message.php";
	$controller = new MessagingService();
	match ($segments[1] ?? "page") {
		"page" => $controller->send_page(),
		"add" => $controller->add(),
		"chat" => $controller->update_chat(),
		"get_last_msg_timestamp" => $controller->get_last_msg_timestamp()
	};
	break;

	case "favorite":
	require "app/controller/favorite.php";
	match ($segments[1] ?? "page") {
		"page" => serve_page(),
		"delete_favorite" => delete_favorite()
	};
	break;

	case "":
	case "index.php":
	include "app/view/home.php";
	break;

	default:
	include "error/404.php";
}
