const container = document.getElementById("progressBar")
const progressBarList = container.getElementsByTagName("div")

const responseField = document.getElementById("responseField")
const emailForm = document.getElementById("emailForm")
const codeForm = document.getElementById("codeForm")
const passwordForm = document.getElementById("passwordForm")
const emailInput = document.getElementById("emailInput")

emailForm.addEventListener("submit", async (event) => {
	event.preventDefault()
	const email = emailInput.value.trim()
	const formData = new FormData()
	formData.append("email", email)
	const response = await fetch("/auth/ask_for_code", { method: "POST", body: formData })
	const data = await response.json()
	if (data.status == "success") {
		emailForm.style.display = "none";
		const emailPlaceholder = document.getElementById("emailPlaceholder")
		emailPlaceholder.innerText = email

		codeForm.classList.toggle("hidden");
	} else {
		respond(data)
	}
	return
})

codeForm.addEventListener("submit", async (event) => {
	event.preventDefault()
	const formData = new FormData(codeForm)
	formData.append("code", Array.from(inputs, (input) => input.value).join(""))
	const response = await fetch("/auth/check_code", {
		method: 'POST',
		body: formData
	})
	const data = await response.json()
	if (data.status == "success") {
		codeForm.classList.toggle("hidden");
		passwordForm.classList.toggle("hidden");
	} else {
		respond(data)
	}
})

passwordForm.addEventListener("submit", async (event) => {
	event.preventDefault()
	const passwordInput = document.getElementById("passwordInput")
	const passwordConfirmationInput = document.getElementById("passwordConfirmation")
	if (passwordInput.value != passwordConfirmationInput.value) {
		const passwordConfirmationLabel = document.getElementById("passwordConfirmationLabel")
		const passwordConfirmationErrorField = document.getElementById("passwordConfirmationErrorField")
		passwordConfirmationLabel.style.border = "1px solid var(--red)"
		passwordConfirmationErrorField.innerText = "Le mot de passe ne correspond pas, veuillez revérifier."
		return
	}
	const formData = new FormData(passwordForm)
	formData.append("email", emailInput.value.trim())
	await fetch("/auth/update_password", { method: "POST", body: formData })
	location.href = "/index.php";
})

function respond(data) {
	responseField.innerText = data.message;
	responseField.classList.toggle("hidden");
}
