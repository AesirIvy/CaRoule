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

const customUpload = document.getElementById("custom-pp-upload");
const ppModIcon = document.getElementById("ppModIcon");
const ppModLabel = document.getElementById("ppModLabel");

customUpload.addEventListener("mouseover", () => {
	const pp = customUpload.children[0];
	pp.style.filter = "opacity(30%)";
	ppModIcon.style.display = "inline-block";
	ppModLabel.style.display = "inline-block";
})

customUpload.addEventListener("mouseout", () => {
	const pp = customUpload.children[0];
	pp.style.filter = "";
	ppModIcon.style.display = "none";
	ppModLabel.style.display = "none";
})

document.getElementById("inputProfilePicture").addEventListener("change", async (event) => {
	const file = event.target.files[0];
	if (file) {
		const formData = new FormData();
		formData.append("img", file);
		const response = await fetch("/account/pp", {
			method: "POST",
			body: formData
		});
		location.reload();
	}
})
