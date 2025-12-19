async function populateBrand() {
	const response = await fetch("/source/data/brand.json")
	const brandData = await response.json()
	brandSelect = document.getElementById("carBrand")
	for (const brand of brandData.list) {
			option = document.createElement("option")
			option.innerText = brand
			brandSelect.appendChild(option)
	}
}

const submitButton = document.getElementById("submitButton")
submitButton.addEventListener("submit", async (event) => {
	event.preventDefault()
	const formData = new FormData(event.target);
	const response = await fetch("/advert/add", {
		method: "POST",
		body: formData
	});
	console.log(await response.text())
	// redirect to the advert
	// location.reload();
})

window.onload = populateBrand()

const occasionCheck = document.getElementById("occasionCheck")
occasionCheck.addEventListener("change", (event) => {
	const additionalInfo = document.getElementById("infoForOccasion")
	if (event.currentTarget.checked) {
		additionalInfo.style.display = "flex"
	} else {
		additionalInfo.style.display = "none"
	}
})

const imageUploader = document.getElementById("imageUploader")
imageUploader.addEventListener("change", (event) => {
	const preview = document.getElementById("previewImage")
	const image = document.createElement("img")
	image.src = URL.createObjectURL(event.currentTarget.files[0])
	preview.appendChild(image)
})
