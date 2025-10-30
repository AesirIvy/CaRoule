<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["logout"])) {
	exit;
}

include $_SERVER["DOCUMENT_ROOT"] . "/include/helper.php";

$ini = parse_ini_file(rpath("/config.ini"));
$con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);

session_start();

header("Content-Type: application/json");
session_destroy();
echo json_encode(["status" => "success", "message" => "Déconnexion réussie"]);
?>