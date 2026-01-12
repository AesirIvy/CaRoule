function buildContainer() {
	const container = document.getElementById("nav-tool");
	container.classList.toggle("hidden");
	return document.getElementsByTagName("body")[0];
}

function quitForm() {
	const element = document.getElementById("connect-form")
	if (!element) { return }
	element.remove()
	const container = document.getElementById("nav-tool")
	container.classList.toggle("hidden")
}

function login() {
	const container = buildContainer();
	const form = document.createElement("form")
	form.setAttribute("id", "connect-form")
	form.setAttribute("method", "POST")
	form.innerHTML = `
	<p id="status"></p>
	<label for="login-email">Email</label>
	<input required type="text" name="email">\
	<label for="login-password">Mot de passe</label>
	<input required type="password" name="password">
	<p>Vous n'avez pas de compte ?<br><a href="/app/view/registration.php">Créez-en un maintenant.</a></p>
	<input type="submit" name="login" value="Confirmer">
	`
	html = document.getElementsByTagName("html")[0]
	html.addEventListener("keydown", (event) => { if (event.code == "Escape") { quitForm() } })

	form.addEventListener("submit", async (event) => {
		event.preventDefault()

		const status = document.getElementById("status")
		const formData = new FormData(form)

		const response = await fetch("/auth/login", {
			method: 'POST',
			body: formData
		});
		const data = await response.json()

		if (data.status == "success") {
			const container = document.getElementById("nav-tool")
			location.reload()
			container.classList.toggle("hidden")
			form.remove()
		} else {
			status.innerText = data.message
			status.style.color = "var(--red-highlight)"
			status.style.display = "block"
		}
	});
	container.append(form);
}

function logout() {
	const container = buildContainer();
	const form = document.createElement("form");
	form.setAttribute("id", "connect-form");
	form.setAttribute("method", "POST");
	form.innerHTML = `
	<a class="input" href="/app/view/account.php">Gérer</a>
	<input type="submit" name="logout" value="Se déconnecter">
	<button type="button" onclick="quitForm()">Annuler</button>
	`
	form.addEventListener("submit", async (event) => {
		event.preventDefault()

		const status = document.getElementById("status")
		const formData = new FormData(form)

		const response = await fetch("/auth/logout", {
			method: 'POST',
			body: formData
		});
		const data = await response.json()

		if (data.status == "success") {
			const container = document.getElementById("nav-tool")
			location.href = "/app/view/home.php"
			container.classList.toggle("hidden")
			form.remove()
		} else if (data.status == "error") {
			status.innerHTML = data.message
			status.style.color = "var(--red-highlight)"
			status.style.display = "block"
		}
	});
	container.append(form);
}
