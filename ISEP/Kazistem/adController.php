<?php
require_once rpath("/app/model/adModel(Kazistem).php");

/**
 * 1. Charge les données de l’annonce
 */
function loadAdData() {
    $id = $_GET["id"] ?? 1; // Si aucun id, on prend 1 par défaut
    return getAdById($id);
    if ($ad) {
        $ad['images'] = getAdPictures($id); // ajoute les images au tableau $ad
    } else {
        $ad['images'] = [];
    }
    return $ad;
}

/**
 * 2. Traite une action éventuelle (ex : bouton "Contacter")
 */
function handleContact() {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // futur traitement : envoyer un mail, enregistrer contact, etc.
        // pour l'instant rien
    }
}

/**
 * 3. Affiche la vue
 */
function showAdPage() {
    $ad = loadAdData();
    include rpath("/app/view/adView.php");
}
