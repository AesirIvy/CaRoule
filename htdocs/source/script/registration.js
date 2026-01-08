const form = document.getElementById("connectForm");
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

	const response = await fetch("/app/controller/registration.php?action=send_code", {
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
