const result = document.getElementById("result")

async function resetDatabase() {
	const response = await fetch("/admin/dbReset", method="POST")
	result.innerHTML = await response.text()
}
