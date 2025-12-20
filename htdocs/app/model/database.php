<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";

class DatabaseManager {
	private $con;

	public function __construct() {
		if (session_status() === PHP_SESSION_NONE) { session_start(); }
		$ini = parse_ini_file(rpath("/config.ini"));
		$this->con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);
	}
}
