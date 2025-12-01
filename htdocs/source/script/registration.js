const form = document.getElementById("connect-form");
form.addEventListener("submit", async (event) => {
	event.preventDefault();

	const status = document.getElementById("status");
	const formData = new FormData(form);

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

const scoreMap = new Map();
scoreMap.set(0, "très faible");
scoreMap.set(1, "faible");
scoreMap.set(2, "moyenne");
scoreMap.set(3, "fort");
scoreMap.set(4, "très forte");

passwordStrenghIndicator = document.getElementById("passwordStrenghIndicator");
passwordInput = document.getElementById("password");
passwordInput.addEventListener("input", () => {
	score = zxcvbn(passwordInput.value).score;
	text = "Force du mot de passe : ";
	passwordStrenghIndicator.textContent = text + scoreMap.get(score);
})
