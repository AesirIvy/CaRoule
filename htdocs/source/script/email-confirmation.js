const inputs = document.querySelectorAll('input[type="text"]')

function handleChange(input, index) {
	const value = input.value.replace(/[^0-9]/g, '')
	input.value = value
	if (value && index < inputs.length - 1) {
		inputs[index + 1].focus()
	}
}

function handleBackspace(event, index) {
	if (event.key === 'Backspace' && !event.currentTarget.value && index > 0) {
		inputs[index - 1].focus()
	}
}

const form = document.getElementById("connectForm");
form.addEventListener("submit", async (event) => {
	event.preventDefault()
	const status = document.getElementById("status")

	const formData = new FormData(form)
	formData.append("code", Array.from(inputs, (input) => input.value).join(""))

	const response = await fetch("/app/controller/registration.php?action=validate", {
		method: 'POST',
		body: formData
	})
	const data = await response.json()
	if (data.status == "success") {
		location.href = data.redirect
	} else if (data.status === "error") {
		status.innerHTML = data.message
		status.style.color = "var(--red-highlight)"
		status.style.display = "block"
	}
})

async function resend() {
	const response = await fetch("/app/controller/registration.php?action=resend_code", {
		method: 'POST'
	})
	const data = await response.json()
	if (data.status == "success") {
		const info = document.getElementById("info")
		info.innerHTML = "Un nouveau code vous a été envoyé."
		info.style.color = "var(--green-highlight)"
		info.style.display = "block"
	} else if (data.status === "error") {
		const status = document.getElementById("status")
		status.innerHTML = data.message
		status.style.color = "var(--red-highlight)"
		status.style.display = "block"
	}
}
