<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";

class Advert {
	private $con;

	public function __construct() {
		$ini = parse_ini_file(rpath("/config.ini"));
		$this->con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);
	}

	public function add() {
		if (session_status() === PHP_SESSION_NONE) { session_start(); }
		// $user_dir = "user/{$_SESSION['UID']}/";
		// if (!is_dir($user_dir . "image")) { mkdir($user_dir . "image", 0775, true); }

		// $uploaded_file = "";

		// if (!empty($_FILES['img']['name'])) {
		// 	$tmp_name = $_FILES['img']['tmp_name'];
		// 	if ($_FILES['img']['error'] === UPLOAD_ERR_OK) {
		// 		$file_name = uniqid(more_entropy: true) . '_' . $_FILES['img']['name'];
		// 		if (move_uploaded_file($tmp_name, $user_dir . "image/" . $file_name)) {
		// 			$uploaded_file = $file_name;
		// 		}
		// 	}
		// }
		$stmt = $this->con->prepare("INSERT INTO Ad (seller_email, make, model, transmission, description, original_price) VALUES (?, ?, ?)");
		$stmt->bind_param("ssi",
			$_SESSION["UID"], $_POST["make"], $_POST["model"], $_POST["transmission"], $_POST["description"], $_POST["original_price"]
			);
		$stmt->execute();
	}

	public function get($id) {
		$stmt = $this->con->prepare("SELECT * FROM Ad WHERE id = ?");
		$stmt->bind_param("i", $id);
		$stmt->execute();
		return $stmt->get_result()->fetch_assoc();
	}
}
