<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/helpers/helper.php";

class SessionManager
{
	public function __construct()
	{
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}
	}

	public function update_chat($chat_id, $chat_username)
	{
		$_SESSION["chat"] = ["id" => $chat_id, "username" => $chat_username];
		var_dump("index.php acted");
		console_log($_SESSION["chat"]);
	}
}
