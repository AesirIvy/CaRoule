const inputs = document.querySelectorAll('.digit')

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
