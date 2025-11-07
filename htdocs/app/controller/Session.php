<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";

class SessionManager()
{
	public function _construct()
	{
		session_start()
	}

	public function add($name, $content)
	{
		$_SESSION[$name] = $content;
	}

	public function remove($name)
	{
		unset($_SESSION[$name]);
	}
}
?>