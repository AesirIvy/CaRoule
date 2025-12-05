<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";

class AdminPanel {
	private $con;

	public function __construct() {
		$ini = parse_ini_file(rpath("/config.ini"));
		$this->con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);
	}

	public function get_ToS($number) {
		$res = $number < 0
			? $this->con->query("SELECT * FROM ToS")
			: $res = $this->con->query("SELECT * FROM ToS WHERE number = {$number}");
		return $res->fetch_all(MYSQLI_ASSOC);
	}
}
