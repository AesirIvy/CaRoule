<?php
$items = $data["items"] ?? [];
$total = (int)($data["total"] ?? 0);
$page = (int)($data["page"] ?? 1);
$perPage = (int)($data["perPage"] ?? 12);
 
$start = ($total === 0) ? 0 : (($page - 1) * $perPage + 1);
$end = min($page * $perPage, $total);
 
$sort = $_GET["sort"] ?? "popular";
 
$sortLabelMap = [
    "popular" => "Plus populaire",
    "price_asc" => "Prix croissant",
    "price_desc" => "Prix décroissant",
    "km_asc" => "Kilométrage croissant",
    "km_desc" => "Kilométrage décroissant",
];
$sortLabel = $sortLabelMap[$sort] ?? "Plus populaire";
 
$currentStyle = strtolower($_GET["body_type"] ?? "sedan"); // ex "hayon"
$displayStyle = ucfirst($currentStyle);
 
$lastPage = (int)ceil(($total ?: 1) / $perPage);
$prev = max(1, $page - 1);
$next = min($lastPage, $page + 1);
 
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }
 
function fmt_eur($n) {
    return number_format((int)$n, 0, ",", " ") . "€";
}
 
function fmt_km($n) {
    return number_format((int)$n, 0, ",", " ") . " Km";
}
 
function fuel_icon($fuel_type) {
    $f = mb_strtolower((string)$fuel_type);
    if (str_contains($f, "élect") || str_contains($f, "elect") || str_contains($f, "hybr")) {
        return "fa-bolt";
    }
    return "fa-gas-pump";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Ça roule – Résultats pour <?= h($displayStyle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
 
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        integrity="sha512-8V4nKXsBpYvydYFfAE3y2N/LYTtC6RjigURkZXgKq3Hvz7oE2RNI3T+74g7iycF1vi6CiHqjK0QImS6r09g1xg=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    />
    <link rel="stylesheet" href="/source/style/Gestion_Voitures.css">
    <script defer src="/source/script/recherche.js"></script>
</head>
 
<body>
<div>
    <!-- HEADER -->
    <header class="entete-principal">
        <div class="entete-interieur">
            <div class="ligne-haut">
                <div class="marque">
                    <img src="/asset/image/logo.svg" alt="Logo Ça roule" class="image-logo" />
                    <span>Ça roule</span>
                </div>
 
                <div class="liens-nav">
                    <a a href="/">Accueil</a>
                    <a href="/app/controller/favorite.php">Favoris</a>
                    <a href="/app/view/messaging.php">Messages</a>
                    <a href="#">Notifications</a>
                    <button class="pastille-profil" type="button">
                        <span>Mon profil</span>
                    </button>
                </div>
            </div>
 
            <div class="bloc-recherche">
                <div class="barre-recherche">
                    <div class="filtres-recherche">
                        <div class="filtre-recherche">
                            <strong>Voiture d'occasion</strong>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="filtre-recherche">
                            <strong>Tous les modèles</strong>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="filtre-recherche">
                            <span class="etiquette">Prix :</span>
                            <strong>Tous les prix</strong>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                    </div>
 
                    <button class="bouton-recherche" type="button">Rechercher</button>
                </div>
            </div>
        </div>
    </header>
 
    <!-- MAIN -->
    <main class="contenu-principal">
        <!-- Sélection style -->
        <h1 class="entete-style">Sélectionnez un style</h1>
 
        <div class="ligne-styles">
            <div class="element-style <?= $currentStyle === "sedan" ? "est-actif" : "" ?>" data-style="sedan">
                <div class="element-style-interieur">
                    <img src="/asset/image/Voitures/recherche/sedanNoir.png" alt="Sedan" class="image-logo" />
                    <div class="libelle-style">Sedan</div>
                </div>
            </div>
 
            <div class="element-style <?= $currentStyle === "coupe" ? "est-actif" : "" ?>" data-style="coupe">
                <div class="element-style-interieur">
                    <img src="/asset/image/Voitures/recherche/coupeNoir.png" alt="Coupe" class="image-logo" />
                    <div class="libelle-style">Coupe</div>
                </div>
            </div>
 
            <div class="element-style <?= $currentStyle === "suv" ? "est-actif" : "" ?>" data-style="suv">
                <div class="element-style-interieur">
                    <img src="/asset/image/Voitures/recherche/suvNoir.png" alt="SUV" class="image-logo" />
                    <div class="libelle-style">SUV</div>
                </div>
            </div>
 
            <div class="element-style <?= $currentStyle === "camion" ? "est-actif" : "" ?>" data-style="camion">
                <div class="element-style-interieur">
                    <img src="/asset/image/Voitures/recherche/camionNoir.png" alt="Camion" class="image-logo" />
                    <div class="libelle-style">Camion</div>
                </div>
            </div>
 
            <div class="element-style <?= $currentStyle === "hayon" ? "est-actif" : "" ?>" data-style="hayon">
                <div class="element-style-interieur">
                    <img src="/asset/image/Voitures/recherche/hayonNoir.png" alt="Hayon" class="image-logo" />
                    <div class="libelle-style">Hayon</div>
                </div>
            </div>
 
            <div class="element-style <?= $currentStyle === "convertible" ? "est-actif" : "" ?>" data-style="convertible">
                <div class="element-style-interieur">
                    <img src="/asset/image/Voitures/recherche/convertibleNoir.png" alt="Convertible" class="image-logo" />
                    <div class="libelle-style">Convertible</div>
                </div>
            </div>
        </div>
 
        <!-- Infos -->
        <div class="haut-liste">
            <div class="fil-ariane">
                <a href="#">Accueil</a> / Liste <?= h($displayStyle) ?>
            </div>
 
            <div class="ligne-haut-liste">
                <div class="groupe-titre-liste">
                    <h2 data-style-courant>Résultats pour <?= h($displayStyle) ?></h2>
                    <div class="compteur-resultats"><?= h($start) ?> – <?= h($end) ?> de <?= h($total) ?> résultats</div>
                </div>
 
                <div class="bloc-tri">
    <span>Trier par :</span>
 
    <select id="sortSelect" class="select-tri">
        <option value="popular" <?= $sort === "popular" ? "selected" : "" ?>><?= h($sortLabelMap["popular"]) ?></option>
        <option value="price_asc" <?= $sort === "price_asc" ? "selected" : "" ?>><?= h($sortLabelMap["price_asc"]) ?></option>
        <option value="price_desc" <?= $sort === "price_desc" ? "selected" : "" ?>><?= h($sortLabelMap["price_desc"]) ?></option>
        <option value="km_asc" <?= $sort === "km_asc" ? "selected" : "" ?>><?= h($sortLabelMap["km_asc"]) ?></option>
        <option value="km_desc" <?= $sort === "km_desc" ? "selected" : "" ?>><?= h($sortLabelMap["km_desc"]) ?></option>
    </select>
</div>
 
            </div>
        </div>
 
        <!-- Produits -->
        <div class="grille-cartes">
            <?php foreach ($items as $ad): ?>
                <?php
                    $title = trim(($ad["make"] ?? "") . " " . ($ad["model"] ?? ""));
                    $original = isset($ad["original_price"]) ? (int)$ad["original_price"] : null;
                    $new = ($ad["new_price"] !== null) ? (int)$ad["new_price"] : null;
                    $price = ($new !== null) ? $new : $original;
 
                    $isSale = ($new !== null && $original !== null && $new < $original);
                    $isUsed = ((int)($ad["is_used"] ?? 0) === 1);
 
                    $badgeText = null;
                    $badgeClass = null;
                    if ($isSale) { $badgeText = "Sale"; $badgeClass = "badge-promo"; }
                    else if ($isUsed) { $badgeText = "Occasion"; $badgeClass = "badge-occasion"; }
 
                    $desc = (string)($ad["description"] ?? "");
                    $descShort = mb_strimwidth($desc, 0, 70, "…");
 
                    $fuelType = (string)($ad["fuel_type"] ?? "");
                    $transmission = (string)($ad["transmission"] ?? "");
                    $mileage = (int)($ad["mileage"] ?? 0);
 
                    $img = (string)($ad["image_path"] ?? "/asset/image/cars/car.png");
                ?>
 
                <article class="carte-vehicule">
                    <div class="conteneur-image-vehicule">
                        <?php if ($badgeText): ?>
                            <span class="badge-carte <?= h($badgeClass) ?>"><?= h($badgeText) ?></span>
                        <?php endif; ?>
 
                        <button class="bouton-favori" type="button">
                            <i class="fa-regular fa-heart"></i>
                        </button>
 
                        <img src="<?= h($img) ?>" alt="<?= h($title) ?>" class="image-vehicule" />
                    </div>
 
                    <div class="corps-carte-vehicule">
                        <div class="ligne-titre-vehicule">
                            <h3 class="nom-vehicule"><?= h($title) ?></h3>
                        </div>
 
                        <p class="sous-titre-vehicule"><?= h($descShort) ?></p>
 
                        <div class="meta-vehicule">
                            <div class="item-meta-vehicule">
                                <i class="fa-regular fa-gauge-high"></i> <?= h(fmt_km($mileage)) ?>
                            </div>
                            <div class="item-meta-vehicule">
                                <i class="fa-solid <?= h(fuel_icon($fuelType)) ?>"></i> <?= h($fuelType) ?>
                            </div>
                            <div class="item-meta-vehicule">
                                <i class="fa-solid fa-gear"></i> <?= h($transmission) ?>
                            </div>
                        </div>
 
                        <div class="pied-carte-vehicule">
                            <div class="prix">
                                <?= h(fmt_eur($price)) ?>
                                <?php if ($isSale): ?>
                                    <span><s><?= h(fmt_eur($original)) ?></s></span>
                                <?php endif; ?>
                            </div>
 
                            <button class="lien-details" type="button"
                                onclick="location.href='/app/controller/publication.php?id=<?= (int)$ad['id'] ?>'">    
                                Voir les détails <i class="fa-solid fa-arrow-right-long"></i>
                            </button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
 
        <!-- Pagination -->
        <?php
            $qsPrev = http_build_query(array_merge($_GET, ["page" => $prev]));
            $qsNext = http_build_query(array_merge($_GET, ["page" => $next]));
        ?>
        <div class="pagination">
            <button class="bouton-page" type="button" <?= $page <= 1 ? "disabled" : "" ?>
                onclick="location.href='/search/results?<?= h($qsPrev) ?>'">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
 
            <button class="bouton-page" type="button" <?= $page >= $lastPage ? "disabled" : "" ?>
                onclick="location.href='/search/results?<?= h($qsNext) ?>'">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div>
    </main>
</div>
</body>
</html>