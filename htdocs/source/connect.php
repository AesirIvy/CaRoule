<?php
include "../include/helper.php";

$ini = parse_ini_file(rpath("/config.ini"));
$con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST["login"])) {
		header('Content-Type: application/json');
		$_SESSION["username"] = $_POST["username"];
		$stmt = $con->prepare("SELECT pwd FROM User WHERE username = ?");
		$stmt->bind_param("s", $_SESSION["username"]);
		$stmt->execute();
		$res = $stmt->get_result();
		$res = $res->fetch_column();
		if (!$res) {
			session_destroy();
			echo json_encode(["status" => "error", "message" => "Identifiants non valides"]);
			exit;
		}
		if (!password_verify($_POST["pwd"], $res)) {
			session_destroy();
			echo json_encode(["status" => "error", "message" => "Mot de passe incorrect"]);
			exit;
		}
		echo json_encode(["status" => "success", "message" => "Connexion réussie"]);
	}
	else if (isset($_POST["logout"])) {
		header('Content-Type: application/json');
		session_destroy();
		echo json_encode(["status" => "success", "message" => "Déconnexion réussie"]);
	}
	else if (isset($_POST["register"])) {
		$_SESSION["username"] = $_POST["username"];
		$stmt = $con->prepare("SELECT * FROM User WHERE username = ? AND pwd = ?");
		$hashed_pwd = password_hash($_POST["pwd"], PASSWORD_DEFAULT);
		$stmt->bind_param("ss", $_SESSION["username"], $hashed_pwd);
		$stmt->execute();
		$res = $stmt->get_result();
		if ($res) {
			header('Content-Type: application/json');
			session_destroy();
			echo json_encode(["status" => "error", "message" => "Identifiants existant, veuillez-vous connecter."]);
			exit;
		}
		$is_company = isset($_POST["is_company"]) ? TRUE : FALSE;
		$stmt = $con->prepare("INSERT INTO User (username, pwd, is_company) VALUES (?, ?, ?)");
		$stmt->bind_param("ssi", $_SESSION["username"], $hashed_pwd, $is_company);
		$stmt->execute();
		$con->commit();
		header("Location: /index.php");
	}

    exit;
}
?>