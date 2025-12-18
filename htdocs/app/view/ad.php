<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";

// if this page need a controller:
// require_once rpath(path_to_a_controller);

echo "<style>";
// if you will need a footer
include rpath("/source/style/footer.css");
echo "</style>";
?>

<link rel="stylesheet" href="/source/style/ad.css">
<script async src="/source/script/ad.js"></script>

<title>Ça Roule | Annonce de voiture</title>

<!--if this page need a header-->
<?php include rpath("/source/hypertext/header.html") ?>

<main>
    <div class="haut_annonce">
        <div class = "titre">
	        <h1 class="titre_voiture">Peugeot 208</h1>
	        <strong class="titre_vendeur">Vendu par koenimail</strong><br>
            Annonce publiée il y a 3 jours 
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
                        <td>Manuelle</td>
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
            <span class="prix">7 900 €</span>
        </div>
        <div class = "Description_encadre">
            Cette voiture contient un moteur de 18 litres, capable d'aller jusqu'à 150 km/h et a une autonomie d'environ 2 jours.<br> 
            Un compteur montrant 546 km de fait avec 4 portes et 5 sièges. Elle roule au pétrole.  
        </div>
        <button class = "Bouton_contact">Contacter</button></p>
    </div>    

</main>

<!--if this page need a footer-->
<?php include rpath("/source/hypertext/footer.html") ?>