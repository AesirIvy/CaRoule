<?php include $_SERVER['DOCUMENT_ROOT'] . "/app/util/global.php" ?>

<link rel="stylesheet" href="/asset/style/connect.css">
<style>
body::before {
	content: "";
	position: absolute;
	display: block;
	z-index: -1;
	width: 100%;
	height: 100%;

	background-image: url("/asset/image/picture/highway-night.avif");
	background-position: center;
	background-size: cover;
	filter: brightness(50%)
}

main {
	align-items: center;
	justify-content: center;
	flex: 1;
}

.checkbox {
	display: flex;
	gap: 1em;
}

.logo {
	width: 5em;
	height: 5em;

	position: absolute;
	margin: 2em;
}

.required::after {
	content: " *";
	color: var(--red-x-highlight);
}

#connect-form {
	position: relative;
	width: 25%;
}

@media (max-width: 640px) {
	#connect-form {
		width: fit-content;
	}
}
</style>
<title>Ça Roule | Inscription</title>

<a href="/index.php"><img class="logo" src="/asset/image/logo.avif"></a>

<main>
<form id="connect-form" method="POST">
	<p id="status"></p>
	<label class="required" for="login-name">Nom d'utilisateur</label>
	<input required type="text" name="username">
	<label class="required" for="login-email">Email</label>
	<input required type="text" name="email">
	<label class="required" for="login-password">Mot de passe</label>
	<input required type="password" name="password">
	<label class="required" for="check-password">Confirmer votre mot de passe</label>
	<input required type="password" name="check-password">
	<div class="checkbox">
		<label>Êtes-vous une entreprise ?</label>
		<input type="checkbox" name="is_company">
	</div>
	<div class="checkbox">
		<input required type="checkbox" name="ToS">
		<label for="ToS">J'ai lu et j'accepte les <a href="/page/cgu.php" target="_blank">conditions d'utilisation</a> et les
		<a href="/page/tos.php" taraget="_blank">mentions légales</a> de CaRoule.</label>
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
	}
});
</script>
