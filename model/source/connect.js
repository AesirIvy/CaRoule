function buildContainer() {
	const container = document.getElementById("nav-tool");
	container.style.display = "none";
	return document.getElementsByTagName("body")[0];
}

function buildForm() {
	const form = document.createElement("form");
	form.setAttribute("class", "login-form");
	form.setAttribute("method", "POST");
	return form;
}

function buildElements() {
	const name_label = document.createElement("label");
	name_label.setAttribute("for", "login-name");
	name_label.append("Nom d'utilisateur :");
	const name_input = document.createElement("input");
	name_input.setAttribute("id", "login-name");
	const pwd_label = document.createElement("label");
	pwd_label.setAttribute("for", "login-pwd");
	pwd_label.append("Mot de passe :");
	const pwd_input = document.createElement("input");
	pwd_input.setAttribute("id", "login-pwd");
	return [name_label, name_input, pwd_label, pwd_input]
}

function login() {
	const container = buildContainer();
	const form = buildForm();
	form.setAttribute("action", "login.php");
	const elements = buildElements();
	for (const element of elements) {
		form.append(element);
	}
	const confirm_button = document.createElement("button");
	confirm_button.append("Confirmer")
	form.append(confirm_button);
	container.append(form);
}

function register() {
	const container = buildContainer();
	const form = buildForm();
	form.setAttribute("action", "register.php");
	const elements = buildElements();
	for (const element in elements) {
		form.append(element);
	}
	const pwd_check_label = document.createElement("label");
	pwd_check_label.setAttribute("for", "login-pwd-check");
	pwd_check_label.append("Confirmer le mot de passe :");
	const pwd_check_input = document.createElement("input");
	pwd_check_input.setAttribute("id", "login-pwd-check");
	const confirm_button = document.createElement("button");
	confirm_button.append("Confirmer")
	form.append(pwd_check_label, pwd_check_input, confirm_button);
	container.append(form);
}
