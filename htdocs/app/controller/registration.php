<?php
if (isset($_GET["action"])) {
	require_once $_SERVER["DOCUMENT_ROOT"] . "/app/model/database.php";
	$dbman = new DatabaseManager("User");

	if ($_GET["action"] == "send_code") {
		header("Content-Type: application/json");
		$res = $dbman->select("email", $_POST["email"]);
		if ($res->num_rows) {
			exit(json_encode(["status" => "error", "message" => "Identifiants existant, veuillez-vous connecter."]));
		}

		$_SESSION["email"] = $_POST["email"];
		$_SESSION["password"] = password_hash($_POST["password"], PASSWORD_DEFAULT);
		$_SESSION["username"] = htmlspecialchars($_POST["username"]);

		$_SESSION["code"] = rand(100000, 999999);
		$_SESSION["expire"] = time() + 300;
		$cmd = "{$_SERVER["DOCUMENT_ROOT"]}/send_mail.py auth@caroule.fr";
		$msg = "Veuillez ne jamais partager ce code.";
		$result = shell_exec("python {$cmd} {$_POST["email"]} \"Code de vérification est {$_SESSION["code"]} \" {$msg} 2>&1");
		if ($result) {
			exit(json_encode(["status" => "error", "message" => $result]));
		} else {
			exit(json_encode(["status" => "success", "redirect" => "/app/controller/registration.php?confirmation"]));
		}
	}

	if ($_GET["action"] == "resend_code") {
		header("Content-Type: application/json");
		$_SESSION["code"] = rand(100000, 999999);
		$_SESSION["expire"] = time() + 300;
		$cmd = "{$_SERVER["DOCUMENT_ROOT"]}/send_mail.py auth@caroule.fr";
		$msg = "Veuillez ne jamais partager ce code.";
		$result = shell_exec("python {$cmd} {$_SESSION["email"]} \"Code de vérification est {$_SESSION["code"]} \" {$msg} 2>&1");
		if ($result) {
			exit(json_encode(["status" => "error", "message" => $result]));
		} else {
			exit(json_encode(["status" => "success"]));
		}
	}

	if ($_GET["action"] == "validate") {
		header("Content-Type: application/json");
		if ($_SESSION["expire"] < time()) {
			exit(json_encode(["status" => "error", "message" => "Le code n'est plus valide."]));
		}

		if ($_POST["code"] == $_SESSION["code"]) {
			// register
			$stmt = $dbman->insert([$_SESSION["email"], $_SESSION["username"], $_SESSION["password"]]);
			$_SESSION["UID"] = $_SESSION["email"];
			exit(json_encode(["status" => "success", "redirect" => "/app/view/account.php"]));
		} else {
			exit(json_encode(["status" => "error", "message" => "Le code {$_POST["code"]} est incorrect."]));
		}
	}
}
?>

<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/util/global.php";
?>

<link rel="stylesheet" href="/source/style/registration.css">
<title>Ça Roule | Inscription</title>

<main>
<a href="/index.php"><img class="logo" src="/asset/image/logo.svg" alt=""></a>

<?php
if (isset($_GET["confirmation"])) {
	include rpath("/source/hypertext/email-confirmation.html");
	echo "</main>";
	echo "<script src='/source/script/email-confirmation.js'></script>";
	exit();
}

include rpath("/source/hypertext/registration.html");
?>

</main>

<script defer src="/source/script/registration.js"></script>
<script defer src="/extern/zxcvbn.js"></script>
