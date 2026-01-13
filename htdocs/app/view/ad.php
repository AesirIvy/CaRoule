<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";
?>


<link rel="stylesheet" href="/source/style/footer.css">
<link rel="stylesheet" href="/source/style/ad.css">
<script async src="/source/script/ad.js"></script>

<title>Ça Roule | Annonce de voiture</title>

<?php include rpath("/app/view/partial/header.php") ?>

<main>

    <div class="haut_annonce">
	    <div class = "titre">
		    <h1 class="titre_voiture"><?= "{$ad["make"]} {$ad["model"]}" ?></h1>
		    <strong class="titre_vendeur">Vendu par <?= $ad["seller_email"] ?></strong><br>
		    Annonce publiée récemment
	    </div>
	    <div class="spec_carousel">
		    <div class="annonce_gauche">
			    <div class="carousel">
				    <div class="carousel-track">
					    <?php
					    foreach ($pictures as $picture) {
						    echo "<img src='{$picture["picture_path"]}' alt='image de la voiture'>";
					    }
					    ?>
				    </div>

				    <button class="flex ctr prev">&lt;</button>
				    <button class="flex ctr next">&gt;</button>
			    </div>
		    </div>
		    <div class="annonce_droite">
			    <table class="tableau_spec">
				    <tr>
					    <th>État de la voiture</th>
						<?php
						if ($ad["is_used"] == TRUE){
							echo "<td>D'occasion</td>";
						}
						else{
							echo "<td>Neuf</td>";
						}
						?>
				    </tr>
				    <tr>
					    <th>Kilométrage</th>
					    <td><?= $ad["mileage"] ?> km</td>
				    </tr>
				    <tr>
					    <th>Carburant</th>
					    <td><?= $ad["fuel_type"] ?></td>
				    </tr>
				    <tr>
					    <th>Boîte</td>
					    <td><?= $ad["transmission"] ?></td>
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
	    <span class="prix"><?= $ad["original_price"] ?>&nbsp;€</span>
	    <div class="Description_encadre"><?= $ad["content"] ?></div>
	    <button class = "Bouton_contact">Contacter</button></p>
    </div>

</main>

<?php include rpath("/source/hypertext/footer.html") ?>
