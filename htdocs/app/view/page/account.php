<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/app/util/global.php";
require_once rpath("/app/controller/Account.php");
?>

<link rel="stylesheet" href="/asset/style/account.css">
<title>Ça Roule | Compte</title>

<?php include rpath("/app/view/partial/header.html") ?>

<?php
$AccountManager = new AccountManager();
$account = $AccountManager->get_account_info();
?>

<main>
<div id="accountModView">
	<?php echo "<img class='profile-picture' src={$account["pp_path"]}>" ?>
	<div>
		<p class="label">Nom</p>
		<div class="value">
			<?php echo "<p>{$account["username"]}</p>" ?>
			<button onclick="editProfile('username')"><img class="icon" src="/asset/image/icon/edit.svg" alt=""></button>
		</div>
	</div>
	<div>
		<p class="label">Email</p>
		<div class="value">
			<?php echo "<p>{$account["email"]}</p>" ?>
			<button onclick="editProfile('email')"><img class="icon" src="/asset/image/icon/edit.svg" alt=""></button>
		</div>
	<div>
</div>
<div id="static">
</div>
</main>
