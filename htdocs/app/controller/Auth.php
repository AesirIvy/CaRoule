<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";
require_once rpath("/app/model/database.php");

class AuthController {
	private $con;
	private $dbman;

	public function __construct() {
		if (session_status() === PHP_SESSION_NONE) { session_start(); }
		$this->dbman = new DatabaseManager("User");
	}

	public function login() {
		header("Content-Type: application/json");
		$res = $this->dbman->select("email", $_POST["email"]);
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
		$res = $this->dbman->select("email", $_POST["email"]);
		if ($res->num_rows) {
			exit(json_encode(["status" => "error", "message" => "Identifiants existant, veuillez-vous connecter."]));
		}

		$hashed_password = password_hash($_POST["password"], PASSWORD_DEFAULT);
		$username = htmlspecialchars($_POST["username"]);
		$stmt = $this->dbman->insert([$_POST["email"], $username, $hashed_password]);

		$_SESSION["UID"] = $_POST["email"];
		exit(json_encode(["status" => "success", "redirect" => "/app/view/account.php"]));
	}
}
