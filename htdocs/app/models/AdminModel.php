<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/helpers/helper.php";

class AdminPanel {
	private $con;

	public function __construct() {
		$ini = parse_ini_file(rpath("/config.ini"));
		$this->con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);
	}

	public function find_last_modified($array) {
		$last_modified = 0;
		foreach($array as $row) {
			$last_modified = $row["last_modified"] > $last_modified ? $row["last_modified"] : $last_modified;
		}
		return $last_modified;
	}

	public function get_clause($table, $number) {
		$res = $number < 0
			? $this->con->query("SELECT * FROM {$table} ORDER BY number")
			: $res = $this->con->query("SELECT * FROM {$table} WHERE number = {$number}");
		return $res->fetch_all(MYSQLI_ASSOC);
	}
}
