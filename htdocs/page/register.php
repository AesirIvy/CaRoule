<?php include "../include/global.php" ?>

<link rel="stylesheet" href="/style/connect.css">
<style>
main {
	align-items: center;
	justify-content: center;
	flex: 1;
}
#connect-form {
	position: relative;
}
</style>
<title>Ça Roule | Inscription</title>

<main>
	<form id="connect-form" method="POST">
		<p id="status"></p>
		<label for="login-name">Nom d'utilisateur :</label>
		<input required type="text" name="username">
		<label for="login-pwd">Mot de passe :</label>
		<input required type="password" name="pwd">
		<label for="check-pwd">Confirmer votre mot de passe :</label>
		<input required type="password" name="check-pwd">
		<label>Êtes-vous une entreprise ?<input type="checkbox" name="is_company"></label>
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

	const response = await fetch("/source/connect.php", {
		method: 'POST',
		body: formData
	});
	const data = await response.json();
	if (data.status === "error") {
		status.innerHTML = data.message;
		status.style.color = "var(--red-highlight)";
	}
});
</script>