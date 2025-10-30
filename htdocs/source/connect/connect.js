function buildContainer() {
	const container = document.getElementById("nav-tool");
	container.classList.toggle("hidden");
	return document.getElementsByTagName("body")[0];
}

function login() {
	const container = buildContainer();
	const form = document.createElement("form");
	form.setAttribute("id", "connect-form");
	form.setAttribute("method", "POST");
	form.innerHTML = `
	<p id="status"></p>
	<label for="login-name">Nom d'utilisateur :</label>
	<input required type="text" name="username">
	<label for="login-pwd">Mot de passe :</label>
	<input required type="password" name="pwd">
	<p>Vous n'avez pas de compte ?<br><a href='/page/registration.php'>Créez-en un maintenant.</a></p>
	<input type="submit" name="login" value="Confirmer">
	`
	form.addEventListener("submit", async (event) => {
		event.preventDefault();

		const status = document.getElementById("status");
		const formData = new FormData(form);
		formData.append('login', 'true');

		const response = await fetch("/source/connect/login.php", {
			method: 'POST',
			body: formData
		});
		const data = await response.json();
		if (data.status == "success") {
			const container = document.getElementById("nav-tool");
			container.innerHTML = `
				<button>
					<span>Mes Notifs</span>
					<img class='icon' src='/asset/2d/icon/bell.svg' alt=''>
				</button>
				<button>
					<span>Mes Messages</span>
					<img class='icon' src='/asset/2d/icon/send.svg' alt=''>
				</button>
				<button>
					<span>Mes Favoris</span>
					<img class='icon' src='/asset/2d/icon/heart.svg' alt=''>
				</button>
				<button onclick='logout()'>
					<span>Mon Profile</span>
					<img class='icon' src='/asset/2d/icon/user.svg' alt=''>
				</button>
			`;
			container.classList.toggle("hidden");
			form.remove()
		} else if (data.status == "error") {
			status.innerHTML = data.message;
			status.style.color = "var(--red-highlight)";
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
	<a href="/page/account.php">Gérer</a>
	<input type="submit" name="logout" value="Se déconnecter">
	<button>Annuler</button>
	`
	form.addEventListener("submit", async (event) => {
		event.preventDefault();

		const status = document.getElementById("status");
		const formData = new FormData(form);
		formData.append('logout', 'true');

		const response = await fetch("/source/connect/logout.php", {
			method: 'POST',
			body: formData
		});
		const data = await response.json();
		if (data.status == "success") {
			const container = document.getElementById("nav-tool");
			container.innerHTML = `
				<button onclick='login()'>
					<span>Mon Profile</span>
					<img class='icon' src='/asset/2d/icon/user.svg' alt=''>
				</button>
			`;
			container.classList.toggle("hidden");
			form.remove()
		} else if (data.status == "error") {
			status.innerHTML = data.message;
			status.style.color = "var(--red-highlight)";
		}
	});
	container.append(form);
}
