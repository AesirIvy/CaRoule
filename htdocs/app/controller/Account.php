<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";
require_once rpath("/app/model/database.php");

class AccountManager {
	private $db_man;

	public function __construct() {
		if (session_status() === PHP_SESSION_NONE) { session_start(); }
		$this->db_man = new DatabaseManager("User");
	}

	public function get_account_info() {
		$res = $this->db_man->select("email", $_SESSION["UID"]);
		return $res->fetch_assoc();
	}

	public function modify_account_info($field, $datum) {
		$this->db_man->update($field, $datum, "email", $_SESSION["UID"]);
	}

	public function pp() {
		$user_dir = "user/{$_SESSION['UID']}/";
		if (!is_dir($user_dir . "image")) { mkdir($user_dir . "image", 0775, true); }

		$uploaded_file = "";

		if (!empty($_FILES['img']['name'])) {
			$tmp_name = $_FILES['img']['tmp_name'];
			if ($_FILES['img']['error'] === UPLOAD_ERR_OK) {
				$file_name = uniqid(more_entropy: true) . '_' . $_FILES['img']['name'];
				if (move_uploaded_file($tmp_name, $user_dir . "image/" . $file_name)) {
					$uploaded_file = $file_name;
				}
			}
		}
		$this->db_man->update("pp_path", $uploaded_file, "email", $_SESSION["UID"]);
	}
}
