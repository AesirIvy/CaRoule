// Bouton des favoris
document.querySelectorAll('.bouton-favori').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const vehicleId = this.getAttribute('data-id');
        const icon = this.querySelector('i');

        // Animation visuelle immédiate
        icon.classList.toggle('fa-regular');
        icon.classList.toggle('fa-solid');
        icon.classList.toggle('active'); // Vous pouvez ajouter du CSS pour la couleur rouge

        // Envoi au serveur
        fetch('/app/controller/favorite_add.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'vehicle_id=' + vehicleId
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                // Si erreur (ex: pas connecté), on annule le changement visuel
                alert("Vous devez être connecté pour ajouter des favoris");
                icon.classList.toggle('fa-regular');
                icon.classList.toggle('fa-solid');
            }
        });
    });
});



document.addEventListener("DOMContentLoaded", () => {
	const styles = document.querySelectorAll(".element-style");

	function setActiveStyle(activeEl) {
		styles.forEach((el) => {
			// 1) classe active
			el.classList.remove("est-actif");

			// 2) image => Noir par défaut
			const img = el.querySelector("img");
			if (img && img.getAttribute("src")) {
				img.setAttribute("src", img.getAttribute("src").replace("Rouge.png", "Noir.png"));
			}
		});

		// Active + image rouge
		activeEl.classList.add("est-actif");
		const activeImg = activeEl.querySelector("img");
		if (activeImg && activeImg.getAttribute("src")) {
			activeImg.setAttribute("src", activeImg.getAttribute("src").replace("Noir.png", "Rouge.png"));
		}
	}

	// Si on arrive avec ?body_type=suv on met déjà le bon actif
	const params = new URLSearchParams(window.location.search);
	const currentStyle = (params.get("body_type") || "sedan").toLowerCase();
	const currentEl = document.querySelector(`.element-style[data-style="${currentStyle}"]`);
	if (currentEl) setActiveStyle(currentEl);

	// Click sur styles
	styles.forEach((el) => {
		el.addEventListener("click", () => {
			// 1) update UI (images)
			setActiveStyle(el);

			// 2) redirection vers ta route DB
			const style = (el.dataset.style || "").toLowerCase();
			if (!style) return;

			const url = new URL(window.location.origin + "/search/results");

			// On garde les params existants sauf page
			const current = new URL(window.location.href);
			current.searchParams.forEach((value, key) => {
				if (key === "page") return;
				url.searchParams.set(key, value);
			});

			url.searchParams.set("body_type", style);
			url.searchParams.set("page", "1");

			window.location.href = url.toString();
		});
	});
});

// TRI
const sortSelect = document.getElementById("sortSelect");
if (sortSelect) {
	sortSelect.addEventListener("change", () => {
		const url = new URL(window.location.href);
		url.searchParams.set("sort", sortSelect.value);
		url.searchParams.set("page", "1"); // reset pagination
		window.location.href = url.toString();
	});
}


