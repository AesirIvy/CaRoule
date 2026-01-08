<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";
require_once rpath("/app/model/database.php");

if (session_status() === PHP_SESSION_NONE) { session_start(); }
$user_dbman = new DatabaseManager("User");

if (isset($_GET["action"])) {
	if ($_GET["action"] == "modify") {
		$user_dbman->update($_POST["field"], $_POST["datum"], "email", $_SESSION["UID"]);
		exit();
	}

	if ($_GET["action"] == "change_pp") {
		$uploaded_file = "";

		if (!empty($_FILES['img']['name'])) {
			$tmp_name = $_FILES['img']['tmp_name'];
			if ($_FILES['img']['error'] === UPLOAD_ERR_OK) {
				$file_name = uniqid(more_entropy: true) . '_' . $_FILES['img']['name'];
				if (move_uploaded_file($tmp_name, $user_dir . "image/" . $file_name)) {
					$uploaded_file = $file_name;
				}
			}
		}
		$user_dbman->update("pp_path", $uploaded_file, "email", $_SESSION["UID"]);
		exit();
	}
}
?>

<link rel="stylesheet" href="/source/style/account.css">
<script async src="/source/script/account.js"></script>
<title>Ça Roule | Compte</title>

<?php
include rpath("/app/view/partial/header.php");
$account = $user_dbman->select("email", $_SESSION["UID"])->fetch_assoc();
?>

<main>
<div id="accountModView" class="flex col ctr">
	<div id="containerProfilePicture">
		<label id="custom-pp-upload">
			<?php
			[$class, $src] = manageProfileDisplay($account["email"], $account["pp_path"], $account["is_company"]);
			echo "<img class='profile-picture {$class}' alt='profile picture' src='{$src}'>";
			?>
			<span class="flex col ctr ppModLabelContainer">
				<img id="ppModIcon" class="icon" src="/asset/image/icon/pp.svg">
				<p id="ppModLabel">changer la photo de profile</p>
			</span>
			<input id="inputProfilePicture" type="file" accept="image/*" name="profile-picture">
		</label>
	</div>
	<div>
		<p class="label">Nom</p>
		<div id="username" class="value">
			<?php echo "<p id='current-username'>{$account["username"]}</p>" ?>
			<button onclick="editProfile('username')"><img class="icon" src="/asset/image/icon/edit.svg" alt=""></button>
			<form class="edit hidden" method="POST">
				<?php echo "<input id='username-input' class='line-edit' type='text' placeholder='{$account["username"]}'>" ?>
				<button type="button" onclick="sendModification('username')"><img class="icon" src="/asset/image/icon/check.svg" alt=""></button>
			</form>
		</div>
	</div>
	<div>
		<p class="label">Email</p>
		<div id="email" class="value">
			<?php echo "<p id='current-email'>{$account["email"]}</p>" ?>
			<button onclick="editProfile('email')"><img class="icon" src="/asset/image/icon/edit.svg" alt=""></button>
			<form class="edit hidden" method="POST">
				<?php echo "<input id='email-input' class='line-edit' type='text' placeholder='{$account["email"]}'>" ?>
				<button type="button" onclick="sendModification('email')"><img class="icon" src="/asset/image/icon/check.svg" alt=""></button>
			</form>
		</div>
	</div>
</div>
<div id="stat">
<?php if (!$account["is_company"]) { exit(); } ?>
	<div class="stat-field">
		<h1>Nombre de publications</h1>
	</div>
	<div class="field">
		<h1>Note moyenne</h1>
	</div>
</div>
</main>
