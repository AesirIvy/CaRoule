<?php

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }
 function fmt_eur($n) {
	return number_format((int)$n, 0, ",", " ") . "€";
}
?>
<link rel="stylesheet" href="/source/style/footer.css">
  	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
	<link
		rel="stylesheet"
		href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
		crossorigin="anonymous"
		referrerpolicy="no-referrer"
	/>
<link rel="stylesheet" href="/source/style/ad.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'].'/source/style/ad.css') ?>">
<script async src="/source/script/ad.js"></script>

<title><?= htmlspecialchars($ad["make"]) ?> <?= htmlspecialchars($ad["model"]) ?> <?= htmlspecialchars($ad["color"]) ?> | Ça Roule</title>

<?php include rpath("/app/view/partial/header.php") ?>

<main>

  <div class="container">

    <!-- LIEN -->
    <div class="breadcrumb">
      Accueil / Annonces / <?= htmlspecialchars($ad["make"]) ?> <?= htmlspecialchars($ad["model"]) ?> <?= htmlspecialchars($ad["color"]) ?>
    </div>

    <!-- TITRE -->
    <h1><?= htmlspecialchars($ad["make"]) ?> <?= htmlspecialchars($ad["model"]) ?> <?= htmlspecialchars($ad["color"]) ?></h1>
    <p class="subtitle">
      Vendu par <?= htmlspecialchars($ad["seller_email"]) ?>
    </p>

    <!-- TAGS -->
    <div class="tags">
      <span><?= $ad["make"] ?></span>
      <span><?= $ad["mileage"] ?> km</span>
      <span><?= $ad["transmission"] ?></span>
      <span><?= $ad["fuel_type"] ?></span>
    </div>

    <section class="content">

      <!-- COLONNE GAUCHE -->
      <div class="left">

        <!-- CAROUSEL -->
        <div class="image-wrapper">

          <span class="badge">Annonce</span>

          <div class="carousel">
            <div class="carousel-track">
              <?php foreach ($pictures as $picture): ?>
                <img src="<?= $picture["path"] ?>" alt="image de la voiture">
              <?php endforeach; ?>
            </div>

            <button class="prev">&#10094;</button>
            <button class="next">&#10095;</button>
          </div>

          <span class="video">Photos</span>
        </div>

        <!-- CARACTÉRISTIQUES -->
        <h2>Caractéristiques</h2>

  <div class="overview">
<?php if (isset($ad["is_used"])): ?>
  <div><strong>Occasion</strong><span><?= ((int)$ad["is_used"] === 1) ? "Oui" : "Non" ?></span></div>
<?php endif; ?>

    <div><strong>Marque</strong><span><?= $ad["make"] ?></span></div>
          <div><strong>Modèle</strong><span><?= $ad["model"] ?></span></div>
          <div><strong>Couleur</strong><span><?= $ad["color"] ?></span></div>
		  <div><strong>Style</strong><span><?= $ad["body_type"] ?></span></div>
          <div><strong>Kilométrage</strong><span><?= $ad["mileage"] ?> km</span></div>
          <div><strong>Boîte</strong><span><?= $ad["transmission"] ?></span></div>
          <div><strong>Portes</strong><span><?= $ad["door_number"] ?></span></div>
          <div><strong>Places</strong><span><?= $ad["seat_number"] ?></span></div>
  <div><strong>Type de moteur</strong><span><?= $ad["engine_type"] ?></span></div>
  <div><strong>Puissance</strong><span><?= $ad["engine_power"] ?> ch</span></div>
  <div><strong>Transmission</strong><span><?= $ad["drive_type"] ?></span></div>
  <div><strong>Type de carburant</strong><span><?= $ad["fuel_type"] ?></span></div>
  <div><strong>Consommation</strong><span><?= $ad["fuel_consumption"] ?> L/100km</span></div>
  <div><strong>Émissions CO₂</strong><span><?= $ad["direct_CO2_emission"] ?> g/km</span></div>
  <div><strong>Poids à vide</strong><span><?= $ad["curb_weight"] ?> kg</span></div>


  <!-- Électrique / hybride -->
  <?php if (!empty($ad["battery_type"])): ?>
    <div><strong>Type de batterie</strong><span><?= $ad["battery_type"] ?></span></div>
  <?php endif; ?>

  <?php if (!empty($ad["battery_capacity"])): ?>
    <div><strong>Capacité batterie</strong><span><?= $ad["battery_capacity"] ?> kWh</span></div>
  <?php endif; ?>

  <?php if (!empty($ad["electric_range"])): ?>
    <div><strong>Autonomie électrique</strong><span><?= $ad["electric_range"] ?> km</span></div>
  <?php endif; ?>

  <?php if (!empty($ad["ac_chargin_time"])): ?>
    <div><strong>Temps de charge AC</strong><span><?= $ad["ac_chargin_time"] ?></span></div>
  <?php endif; ?>


        </div>

        <!-- DESCRIPTION -->
        <h2>Description</h2>
        <p class="description">
          <?= nl2br(htmlspecialchars($ad["description"])) ?>
        </p>

      </div>

      <!-- COLONNE DROITE -->
      <aside class="right">

        <!-- PRIX -->
        <div class="price-box">

		  <?php
    $original = isset($ad["original_price"]) ? (int)$ad["original_price"] : null;
    $new = isset($ad["new_price"]) ? (int)$ad["new_price"] : null;
    $price = ($new !== null) ? $new : $original;
	$save = ($new > $original) ? ($new - $original) : ($original - $new);
  ?>

      <span class="old"><?= h(fmt_eur($original)) ?></span>
  <p class="price"><span class="price"><?= h(fmt_eur($price)) ?></span></p>

              <p class="save">Économisez <?= h(fmt_eur($save)) ?></p>


          <button class="primary Bouton_contact">Proposez une offre</button>
        </div>

        <!-- VENDEUR -->
        <div class="dealer">
          <img src="/asset/image/koenimail.png" alt="vendeur">

          <h3><?= htmlspecialchars($ad["seller_email"]) ?></h3>

          <button class="primary">Envoyer un message</button>

        </div>

      </aside>

    </section>

  </div>

</main>


<?php include rpath("/source/hypertext/footer.html") ?>
