<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/util/global.php";
require_once rpath("/app/controller/Account.php");
?>

<link rel="stylesheet" href="/source/style/account.css">
<script async src="/source/script/account.js"></script>
<title>Ça Roule | Gestionnaire de compte</title>

<?php include rpath("/source/hypertext/header.html") ?>

<?php
$AccountManager = new AccountManager();
$account = $AccountManager->get_account_info();
?>

<main>
<div id="accountModView">
	<?php echo "<img class='profile-picture' src={$account["pp_path"]}>" ?>
	<div>
		<p class="label">Nom</p>
		<div id="username" class="value">
			<?php echo "<p>{$account["username"]}</p>" ?>
			<button onclick="editProfile('username')"><img class="icon" src="/asset/image/icon/edit.svg" alt=""></button>
			<form class="edit hidden" method="POST">
				<input id="username-input" class="line-edit" type="text">
				<button onclick="sendModification('username')"><img class="icon" src="/asset/image/icon/check.svg" alt=""></button>
			</form>
		</div>
	</div>
	<div>
		<p class="label">Email</p>
		<div id="email" class="value">
			<?php echo "<p>{$account["email"]}</p>" ?>
			<button onclick="editProfile('email')"><img class="icon" src="/asset/image/icon/edit.svg" alt=""></button>
			<form class="edit hidden" method="POST">
				<input id="email-input" class="line-edit" type="text">
				<button onclick="sendModification('email')"><img class="icon" src="/asset/image/icon/check.svg" alt=""></button>
			</form>
		</div>
	<div>
</div>
<div id="static">
</div>
</main>
