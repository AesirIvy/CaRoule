<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["register"])) {
	exit;
}

include $_SERVER["DOCUMENT_ROOT"] . "/include/helper.php";

$ini = parse_ini_file(rpath("/config.ini"));
$con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);

session_start();

header("Content-Type: application/json");
$stmt = $con->prepare("SELECT pwd FROM User WHERE username = ?");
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

$res = $con->query("SELECT id FROM User WHERE username = '{$_POST['username']}' AND pwd = '{$hashed_pwd}'");
$_SESSION["UID"] = $res->fetch_column();
echo json_encode(["status" => "success", "redirect" => "/page/account.php"]);
?>