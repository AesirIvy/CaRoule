<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";
require_once rpath("/app/model/database.php");

class AuthController {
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

	public function reset_password() {
		require_once rpath("/app/util/global.php");
		include rpath("/source/hypertext/password-reset.html");
	}

	public function send_code() {
		$res = $this->dbman->select("email", $_POST["email"]);
		if (!$res->num_rows) {
			exit(json_encode(["status" => "error", "message" => "Votre email n'existe pas dans notre base de données."]));
		}
		$error = send_code($_POST["email"]);
		if ($error) {
			exit(json_encode(["status" => "error", "message" => $error]));
		}
		exit(json_encode(["status" => "success"]));
	}

	public function check_code() {
		if ($_SESSION["expire"] < time()) {
			exit(json_encode(["status" => "error", "message" => "Le code n'est plus valide."]));
		}

		if ($_POST["code"] == $_SESSION["code"]) {
			exit(json_encode(["status" => "success"]));
		} else {
			exit(json_encode(["status" => "error", "message" => "Le code saisi est incorrect."]));
		}
	}

	public function update_password() {
		$_SESSION["UID"] = $_POST["email"];
		$password = password_hash($_POST["password"], PASSWORD_DEFAULT);
		$this->dbman->update("password", $password, "email", $_POST["email"]);
		exit(json_encode(["status" => "success"]));
	}
}
