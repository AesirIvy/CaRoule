<?php
include "../include/helper.php";

$ini = parse_ini_file(rpath("/config.ini"));
$con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	header('Content-Type: application/json');
    if (isset($_POST["login"])) {
		$_SESSION["username"] = $_POST["username"];
		$_SESSION["password"] = $_POST["password"];
		$stmt = $con->prepare("SELECT * FROM User WHERE username = ? AND pwd = ?");
		$stmt->bind_param("ss", $_SESSION["username"], $_SESSION["password"]);
		$stmt->execute();
		$res = $stmt->get_result();
		if ($res->num_rows) {
			echo json_encode(["status" => "success", "message" => "Connexion réussie"]);
		} else {
			session_destroy();
			echo json_encode(["status" => "error", "message" => "Identifiants non valides"]);
		}
	}
	else if (isset($_POST["logout"])) {
		session_destroy();
		echo json_encode(["status" => "success", "message" => "Déconnexion réussie"]);
	}

    exit;
}
?>