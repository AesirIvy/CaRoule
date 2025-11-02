<?php
include $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";

class AuthController {
	private $con;

	public function __construct() {
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}
		$ini = parse_ini_file(rpath("/config.ini"));
		$this->con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);
	}

	public function login() {
		header("Content-Type: application/json");
		$stmt = $this->con->prepare("SELECT id, pwd FROM User WHERE username = ?");
		$stmt->bind_param("s", $_POST["username"]);
		$stmt->execute();
		$res = $stmt->get_result();
		if (!$res->num_rows) {
			echo json_encode(["status" => "error", "message" => "Identifiants non valides"]);
			exit;
		}

		while ($row = $res->fetch_assoc()) {
			if (password_verify($_POST["pwd"], $row["pwd"])) {
				$_SESSION["UID"] = $row["id"];
			}
		}
		if (!isset($_SESSION["UID"])) {
			echo json_encode(["status" => "error", "message" => "Mot de passe incorrect"]);
			exit;
		}
		echo json_encode(["status" => "success", "message" => "Connexion réussie"]);
	}

	public function logout() {
		header("Content-Type: application/json");
		session_destroy();
		echo json_encode(["status" => "success", "message" => "Déconnexion réussie"]);
	}

	public function register() {
		header("Content-Type: application/json");
		$stmt = $this->con->prepare("SELECT pwd FROM User WHERE username = ?");
		$stmt->bind_param("s", $_POST["username"]);
		$stmt->execute();
		$res = $stmt->get_result();

		while ($row = $res->fetch_assoc()) {
			if (password_verify($_POST["pwd"], $row["pwd"])) {
				echo json_encode(["status" => "error", "message" => "Identifiants existant, veuillez-vous connecter."]);
				exit;
			}
		}
		$is_company = isset($_POST["is_company"]) ? TRUE : FALSE;
		$stmt = $con->prepare("INSERT INTO User (username, pwd, is_company) VALUES (?, ?, ?)");
		$hashed_pwd = password_hash($_POST["pwd"], PASSWORD_DEFAULT);
		$stmt->bind_param("ssi", $_POST["username"], $hashed_pwd, $is_company);
		$stmt->execute();
		$con->commit();

		$stmt = $this->con->prepare("SELECT pwd FROM User WHERE username = ? AND pwd = ?");
		$stmt->bind_param("ss", $_POST["username"], $hashed_pwd);
		$stmt->execute();
		$res = $stmt->get_result();
		$_SESSION["UID"] = $res->fetch_column();
		echo json_encode(["status" => "success", "redirect" => "/app/view/page/account.php"]);
	}
}
?>