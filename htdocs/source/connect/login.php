<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["login"])) {
	exit;
}

include $_SERVER["DOCUMENT_ROOT"] . "/include/helper.php";

$ini = parse_ini_file(rpath("/config.ini"));
$con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);

session_start();

header("Content-Type: application/json");
$stmt = $con->prepare("SELECT id, pwd FROM User WHERE username = ?");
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
?>