const form = document.getElementById("connect-form");
form.addEventListener("submit", async (event) => {
	event.preventDefault();

	const status = document.getElementById("status");

	// validation
	const passwordInput = document.getElementById("password")
	const passwordConfirmationInput = document.getElementById("passwordConfirmation")
	if (passwordInput.value != passwordConfirmationInput.value) {
		const passwordConfirmationLabel = document.getElementById("passwordConfirmationLabel")
		const passwordConfirmationErrorField = document.getElementById("passwordConfirmationErrorField")
		passwordConfirmationLabel.style.border = "1px solid var(--red)"
		passwordConfirmationErrorField.innerText = "Le mot de passe ne correspond pas, veuillez revérifier."
		return
	}

	const formData = new FormData(form);

	const response = await fetch("/auth/register", {
		method: 'POST',
		body: formData
	});
	const data = await response.json()
	if (data.status == "success") {
		location.href = data.redirect;
	} else if (data.status === "error") {
		status.innerHTML = data.message;
		status.style.color = "var(--red-highlight)";
		status.style.display = "block";
	}
});

for (const button of document.querySelectorAll(".toggle-password-view")) {
	button.addEventListener("click", () => {
		const img = button.children[0];
		const input = button.parentElement.parentElement.children[1];
		if (img.getAttribute("src") == "/asset/image/icon/eye-open.svg") {
			img.src = "/asset/image/icon/eye-close.svg";
			input.type = "text";
		} else {
			img.src = "/asset/image/icon/eye-open.svg";
			input.type = "password"
		}
	});
}

passwordStrenghIndicator = document.getElementById("passwordStrenghIndicator")
passwordInput = document.getElementById("password")
passwordInput.addEventListener("input", () => {
	const username = document.getElementById("username").value
	const pwd = passwordInput.value

	crackTime = zxcvbn(pwd, user_inputs=[username]).crack_times_display.online_no_throttling_10_per_second
	content = `<div>Temps pour déchiffrer : ${crackTime}</div>`

	const check_obj = {
		length: pwd.length >= 8,
		digit: /\d/.test(pwd),
		lowercase: /[a-z]/.test(pwd),
		uppercase: /[A-Z]/.test(pwd),
		special: /[!@#$€¥%:;,'`~=\^<>&\*\(\)\[\]\{\}_+\-\?\.]/.test(pwd)
	}
	content += `<div style="color: ${check_obj.length ? 'var(--green)' : 'var(--red)'}">✓ Au moins 8 characters</div>`
	content += `<div style="color: ${check_obj.digit ? 'var(--green)' : 'var(--red)'}">✓ Au moins 1 chiffre</div>`
	content += `<div style="color: ${check_obj.lowercase ? 'var(--green)' : 'var(--red)'}">✓ Au moins 1 lettre minuscule</div>`
	content += `<div style="color: ${check_obj.uppercase ? 'var(--green)' : 'var(--red)'}">✓ Au moins 1 lettre majuscule</div>`
	content += `<div style="color: ${check_obj.special ? 'var(--green)' : 'var(--red)'}">✓ Au moins 1 caractère spécial</div>`
	passwordStrenghIndicator.innerHTML = content
})
