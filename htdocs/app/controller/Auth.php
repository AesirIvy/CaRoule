<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";

class AuthController {
	private $con;

	public function __construct() {
		if (session_status() === PHP_SESSION_NONE) { session_start(); }
		$ini = parse_ini_file(rpath("/config.ini"));
		$this->con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);
	}

	public function login() {
		header("Content-Type: application/json");
		$stmt = $this->con->prepare("SELECT password FROM User WHERE email = ?");
		$stmt->bind_param("s", $_POST["email"]);
		$stmt->execute();
		$res = $stmt->get_result();
		if (!$res->num_rows) {
			exit(json_encode(["status" => "error", "message" => "Identifiants non valides"]));
		}

		$row = $res->fetch_assoc();
		if (!password_verify($_POST["password"], $row["password"])) {
			exit(json_encode(["status" => "error", "message" => "Mot de passe incorrect"]));
		}

		$_SESSION["UID"] = $_POST["email"];
		exit(json_encode(["status" => "success", "message" => "Connexion réussie"]));
	}

	public function logout() {
		header("Content-Type: application/json");
		session_destroy();
		exit(json_encode(["status" => "success", "message" => "Déconnexion réussie"]));
	}

	public function register() {
		header("Content-Type: application/json");
		$stmt = $this->con->prepare("SELECT email FROM User WHERE email = ?");
		$stmt->bind_param("s", $_POST["email"]);
		$stmt->execute();
		$res = $stmt->get_result();

		if ($res->num_rows) {
			exit(json_encode(["status" => "error", "message" => "Identifiants existant, veuillez-vous connecter."]));
		}
		$stmt = $this->con->prepare("INSERT INTO User (email, username, password) VALUES (?, ?, ?)");
		$hashed_password = password_hash($_POST["password"], PASSWORD_DEFAULT);
		$username = htmlspecialchars($_POST["username"]);
		$stmt->bind_param("sssi", $_POST["email"], $username, $hashed_password);
		$stmt->execute();

		$_SESSION["UID"] = $_POST["email"];
		exit(json_encode(["status" => "success", "redirect" => "/app/view/account.php"]));
	}
}
