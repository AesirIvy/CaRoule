    const elementsStyle = document.querySelectorAll(".element-style");
    const titreStyleCourant = document.querySelector("[data-style-courant]");

    elementsStyle.forEach((element) => {
      element.addEventListener("click", () => {
        elementsStyle.forEach((el) => el.classList.remove("est-actif"));
        element.classList.add("est-actif");

        const libelle =
          element.querySelector(".libelle-style")?.textContent?.trim() || "Hayon";

        if (titreStyleCourant) {
          titreStyleCourant.textContent = "Résultats pour " + libelle;
        }
      });
    });

    const boutonsFavori = document.querySelectorAll(".bouton-favori");
    boutonsFavori.forEach((bouton) => {
      bouton.addEventListener("click", () => {
        bouton.classList.toggle("est-actif");
      });
    });

    const pastilleTri = document.querySelector(".pastille-tri");
    if (pastilleTri) {
      pastilleTri.addEventListener("click", () => {
        pastilleTri.classList.toggle("est-ouvert");
      });
    }