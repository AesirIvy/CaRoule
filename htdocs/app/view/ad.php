<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";

// if this page need a controller:
// require_once rpath(path_to_a_controller);

// if you will need a footer
include rpath("/source/style/footer.css");
include rpath("/source/style/header.css");
?>

<link rel="stylesheet" href="/source/style/ad.css">
<script async src="/source/script/ad.js"></script>

<title>Ça Roule | Annonce de voiture</title>

<!--if this page need a header-->
<?php include rpath("/source/hypertext/header.html") ?>

<main>
	<h1>(Voiture, marque, modèle)</h1>
	<p>Vendu par (utilisateur)</p>
	<div class="carousel">
        <div class="carousel-track">
            <img src="/asset/image/Voitures/voiture_1.jpg" alt="Image 1">
            <img src="/asset/image/Voitures/voiture_2.jpg" alt="Image 2">
            <img src="/asset/image/Voitures/voiture_3.jpg" alt="Image 3">
        </div>

        <button class="prev">&#10094;</button>
        <button class="next">&#10095;</button>
    </div>
	<p class = "contact_desc_line"> Description <button>Contacter</button></p>

</main>

<!--if this page need a footer-->
<?php include rpath("/source/hypertext/footer.html") ?>