<?php include $_SERVER['DOCUMENT_ROOT'] . "/app/util/global.php" ?>

<link rel="stylesheet" href="/source/style/registration.css">
<title>Ça Roule | Inscription</title>

<a href="/index.php"><img class="logo" src="/asset/image/logo.avif"></a>

<main>
<form id="connect-form" method="POST">
	<p id="status"></p>
	<label for="login-name">
		<p class="required">Nom d'utilisateur</p>
		<input required type="text" name="username">
	</label>
	<label for="login-email">
		<p class="required">Email</p>
		<input required type="text" name="email">
	</label>
	<label for="login-password">
		<p class="required">Mot de passe</p>
		<input required type="password" name="password">
	</label>
	<label for="check-password">
		<p class="required">Confirmer votre mot de passe</p>
		<input required type="password" name="check-password">
	</label>
	<div class="checkbox">
		<label>Êtes-vous une entreprise ?
		<input type="checkbox" name="is_company"></label>
	</div>
	<div class="checkbox">
		<input required type="checkbox" name="ToS">
		<label class="term" for="ToS">
			J'ai lu et j'accepte les <a href="/app/view/cgu.php" target="_blank">conditions d'utilisation</a><br>
			et les <a href="/app/view/tos.php" taraget="_blank">mentions légales</a> de CaRoule.
		</label>
	</div>
	<input type="submit" name="register" value="Confirmer">
</form>
</main>

<script>
const form = document.getElementById("connect-form");
form.addEventListener("submit", async (event) => {
	event.preventDefault();

	const status = document.getElementById("status");
	const formData = new FormData(form);
	formData.append("register", "true");

	const response = await fetch("/auth/register", {
		method: 'POST',
		body: formData
	});
	const data = await response.json();
	if (data.status == "success") {
		location.href = data.redirect;
	} else if (data.status === "error") {
		status.innerHTML = data.message;
		status.style.color = "var(--red-highlight)";
		stutus.style.display = "block";
	}
});
</script>
