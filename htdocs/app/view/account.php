<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/util/global.php";
require_once rpath("/app/controller/Account.php");
?>

<link rel="stylesheet" href="/source/style/account.css">
<script async src="/source/script/account.js"></script>
<title>Ça Roule | Compte</title>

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
