<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";

class DatabaseManager {
	private $con;
	private $table;

	public function __construct($table) {
		if (session_status() === PHP_SESSION_NONE) { session_start(); }
		$ini = parse_ini_file(rpath("/config.ini"));
		$this->con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);
		$this->table = $table;
	}

	public function delete($target, $value) {
		$stmt = $this->con->prepare("DELETE FROM {$this->table} WHERE {$target} = ?");
		$param = is_int($value) ? "i" : "s";
		$stmt->bind_param($param, $value);
		$stmt->execute();
	}

	public function insert($values) {
		$command = "INSERT INTO {$this->table}";
		switch ($this->table) {
			case "Ad":
			$stmt = $this->con->prepare("{$command} (seller_email, make, model, transmission, description, original_price)" .
				"VALUES (?, ?, ?, ?, ?, ?)");
			$stmt->bind_param("sssssi", $values[0], $values[1], $values[2], $values[3], $values[4], $values[5]);
			break;

			case "Forum_Topic":
			$stmt = $this->con->prepare("{$command} (title, author_email) VALUES (?, ?)");
			$stmt->bind_param("ss", $values[0], $values[1]);
			break;

			case "Forum_Response":
			$stmt = $this->con->prepare("{$command} (content, topic_id, author_email) VALUES (?, ?, ?)");
			$stmt->bind_param("sis", $values[0], $values[1], $values[2]);
			break;

			case "Picture":
			$stmt = $this->con->prepare("{$command} (ad_id, path) VALUES (?, ?)");
			$stmt->bind_param("is", $values[0], $values[1]);
			break;

			case "User":
			$stmt = $this->con->prepare("{$command} (email, username, password) VALUES (?, ?, ?)");
			$stmt->bind_param("sss", $values[0], $values[1], $values[2]);
			break;
		}
		$stmt->execute();
		return $stmt->insert_id;
	}

	public function select($target, $value=NULL) {
		if ($this->table == "Favorite" || $this->table == "Picture") {
			$join = "INNER JOIN Ad ON ad_id = Ad.id";
		} else {
			$join = "";
		}

		if ($target === "all") {
			$stmt = $this->con->prepare("SELECT * FROM {$this->table} {$join}");
		} else {
			$stmt = $this->con->prepare("SELECT * FROM {$this->table} {$join} WHERE {$target} = ?");
			$param = is_int($value) ? "i" : "s";
			$stmt->bind_param($param, $value);
		}
		$stmt->execute();
		return $stmt->get_result();
	}

	public function select_ordered($target) {
		return $this->con->query("SELECT * FROM {$this->table} ORDER BY {$target}");
	}

	public function update($field, $datum, $target, $value) {
		$stmt = $this->con->prepare("UPDATE {$this->table} SET {$field} = ? WHERE {$target} = ?");
		$param = is_int($datum) ? "i" : "s";
		$param = $param . (is_int($value) ? "i" : "s");
		$stmt->bind_param($param, $datum, $value);
		$stmt->execute();
	}
}
