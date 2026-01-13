<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";
require_once rpath("/app/model/database.php");

class AuthController {
	private $user_dbman;

	public function __construct() {
		if (session_status() === PHP_SESSION_NONE) { session_start(); }
		$this->user_dbman = new DatabaseManager("User");
	}

	public function login() {
		header("Content-Type: application/json");
		$res = $this->user_dbman->select("email", $_POST["email"]);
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

	public function ask_for_code() {
		$res = $this->user_dbman->select("email", $_POST["email"]);
		if (!$res->num_rows) {
			exit(json_encode(["status" => "error", "message" => "Votre email n'existe pas dans notre base de données."]));
		}
		$error = $this->send_code($_POST["email"]);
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
			if (isset($_SESSION["tmp-mail"])) {
				$this->create_user();
				exit(json_encode(["status" => "success", "redirect" => "/app/controller/account.php"]));
			}
			exit(json_encode(["status" => "success", "redirect" => "/index.php"]));
		} else {
			exit(json_encode(["status" => "error", "message" => "Le code saisi est incorrect."]));
		}
	}

	public function update_password() {
		$_SESSION["UID"] = $_POST["email"];
		$password = password_hash($_POST["password"], PASSWORD_DEFAULT);
		$this->user_dbman->update("password", $password, "email", $_POST["email"]);
		exit(json_encode(["status" => "success"]));
	}

	public function confirmation() {
		header("Content-Type: application/json");
		$res = $this->user_dbman->select("email", $_POST["email"]);
		if ($res->num_rows) {
			exit(json_encode(["status" => "error", "message" => "Identifiants existant, veuillez-vous connecter."]));
		}

		$_SESSION["tmp-mail"] = $_POST["email"];
		$_SESSION["password"] = password_hash($_POST["password"], PASSWORD_DEFAULT);
		$_SESSION["username"] = htmlspecialchars($_POST["username"]);

		$result = $this->send_code($_POST["email"]);
		if ($result) {
			exit(json_encode(["status" => "error", "message" => $result]));
		} else {
			exit(json_encode(["status" => "success", "redirect" => "/auth/register_confirmation"]));
		}
	}

	public function resend_code() {
		header("Content-Type: application/json");
		$result = $this->send_code($_SESSION["tmp-email"]);
		if ($result) {
			exit(json_encode(["status" => "error", "message" => $result]));
		} else {
			exit(json_encode(["status" => "success"]));
		}
	}

	public function create_user() {
		header("Content-Type: application/json");
		if ($_SESSION["expire"] < time()) {
			exit(json_encode(["status" => "error", "message" => "Le code n'est plus valide."]));
		}

		if ($_POST["code"] == $_SESSION["code"]) {
			// register
			$_SESSION["email"] = $_SESSION["tmp-mail"];
			$stmt = $this->user_dbman->insert([$_SESSION["email"], $_SESSION["username"], $_SESSION["password"]]);
			$_SESSION["UID"] = $_SESSION["email"];
			// create user directory
			$user_dir = rpath("/user/{$_SESSION['UID']}");
			foreach(["document", "image", "video"] as $folder) {
				if (!is_dir("{$user_dir}/{$folder}")) { mkdir("{$user_dir}/{$folder}", 0775, true); }
			}
		} else {
			exit(json_encode(["status" => "error", "message" => "Le code {$_POST["code"]} est incorrect."]));
		}
	}


	public function register($page="default") {
		require_once $_SERVER['DOCUMENT_ROOT'] . "/app/util/global.php";
	?>

		<link rel="stylesheet" href="/source/style/registration.css">
		<title>Ça Roule | Inscription</title>

		<main>
		<a href="/index.php"><img class="logo" src="/asset/image/logo.svg" alt=""></a>

		<?php
		if ($page == "confirmation") {
			include rpath("/source/hypertext/email-confirmation.html");
			echo "</main>";
			echo "<script src='/source/script/email-confirmation.js'></script>";
			echo "<script src='/source/script/code-input.js'></script>";
			exit();
		}

		include rpath("/source/hypertext/registration.html");
		?>

		</main>

		<script async src="/extern/zxcvbn.js"></script>
		<script defer src="/source/script/registration.js"></script>
		<script defer src="/source/script/password-strength.js"></script>
<?php
	}

	private function send_code($email) {
		$_SESSION["code"] = rand(100000, 999999);
		$_SESSION["expire"] = time() + 300;
		$cmd = "{$_SERVER["DOCUMENT_ROOT"]}/send_mail.py auth@caroule.fr";
		$msg = "Veuillez ne jamais partager ce code.";
		return shell_exec("python {$cmd} {$email} \"Code de vérification est {$_SESSION["code"]} \" \"{$msg}\" 2>&1");
	}
}
?>
