<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";
require_once rpath("/app/controller/Advert.php");
$controller = new Advert();
$info = $controller->get(2);

echo "<style>";
include rpath("/source/style/footer.css");
echo "</style>";
?>

<link rel="stylesheet" href="/source/style/ad.css">
<script async src="/source/script/ad.js"></script>

<title>Ça Roule | Annonce de voiture</title>

<?php include rpath("/app/view/partial/header.php") ?>

<main>

<div class="haut_annonce">
	<div class = "titre">
		<h1 class="titre_voiture"><?= $info["make"] ?></h1>
		<strong class="titre_vendeur">Vendu par <?= $info["seller_email"] ?></strong><br>
		Annonce publiée récemment
	</div>
	<div class="spec_carousel">
		<div class="annonce_gauche">
			<div class="carousel">
				<div class="carousel-track">
					<img src="/asset/image/Voitures/voiture_1.jpg" alt="Image 1">
					<img src="/asset/image/Voitures/voiture_2.jpg" alt="Image 2">
					<img src="/asset/image/Voitures/voiture_3.jpg" alt="Image 3">
				</div>

				<button class="prev">&#10094;</button>
				<button class="next">&#10095;</button>
			</div>
		</div>
		<div class="annonce_droite">
			<table class="tableau_spec">
				<tr>
					<th>Année</th>
					<td>2018</td>
				</tr>
				<tr>
					<th>Kilométrage</th>
					<td>54 600 km</td>
				</tr>
				<tr>
					<th>Carburant</th>
					<td>Essence</td>
				</tr>
				<tr>
					<th>Boîte</td>
					<td><?= $info["transmission"] ?></td>
				</tr>
				<tr>
					<th>Portes</th>
					<td>5</td>
				</tr>
			</table>
		</div>
	</div>
</div>
<div class = "contact_desc_line">
	<div class="boite_prix">
		<span class="prix"><?= $info["original_price"] ?>&nbsp;€</span>
	</div>
	<div class="Description_encadre">
		<?= $info["description"] ?>
	</div>
	<button class = "Bouton_contact">Contacter</button></p>
</div>

</main>

<!--if this page need a footer-->
<?php include rpath("/source/hypertext/footer.html") ?>
