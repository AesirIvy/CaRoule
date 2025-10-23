function login() {
	const body = document.getElementsByTagName("body")[0];
	const form = document.createElement("form");
	form.setAttribute("class", "login-form");
	form.setAttribute("action", "login.php");
	form.setAttribute("method", "POST");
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
	const pwd_check_label = document.createElement("label");
	pwd_check_label.setAttribute("for", "login-pwd-check");
	pwd_check_label.append("Confirmer le mot de passe :");
	const pwd_check_input = document.createElement("input");
	pwd_check_input.setAttribute("id", "login-pwd-check");
	form.append(name_label, name_input, pwd_label, pwd_input, pwd_check_label, pwd_check_input);
	body.append(form);
}
