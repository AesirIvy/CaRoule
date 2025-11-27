function editProfile(field) {
	container = document.getElementById(field);
	for (const element of container.children) {
		element.classList.toggle("hidden");
	}
}

async function sendModification(field) {
	const datum = document.getElementById(`${field}-input`).value.trim();
	if (!datum || datum == document.getElementById(`current-${field}`).innerText) {
		editProfile(field);
		return;
	}
	await fetch("/account/modify", {
		method: "POST",
		headers: {"Content-Type": "application/x-www-form-urlencoded"},
		body: `field=${field}&datum=${datum}`
	});
	location.reload();
}

Array.from(document.getElementsByClassName("line-edit")).forEach(input => {
	input.addEventListener("blur", () => {
		input.parentElement.style.borderBottom = "1px solid var(--front-color-dim)";
	});
	input.addEventListener("focus", () => {
		input.parentElement.style.borderBottom = "1px solid var(--red-highlight)";
	});
});
