const passwordInput = document.getElementById("passwordInput")
const passwordStrenghIndicator = document.getElementById("passwordStrenghIndicator")
const passwordConfirmationInput = document.getElementById("passwordConfirmation")

passwordInput.addEventListener("input", () => {
	const pwd = passwordInput.value
	crackTime = zxcvbn(pwd).crack_times_display.online_no_throttling_10_per_second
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
