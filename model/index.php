<!DOCTYPE html>

<?php
include "source/helper.php";

$ini = parse_ini_file("config.ini");
$con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);

// find a way to store the client sessions if they chose it
// currentlty unsaved -> need reconnection
$account = NULL;
?>

<html lang="fr">

<head>
	<meta charset="utf-8">
	<meta name="description" content="Site qui met en relation les clients avec les vendeurs d'automobiles.">
	<meta name="color-scheme" content="dark light">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="/master.css">
	<link rel="stylesheet" href="/style/brand.css">
	<!-- <link rel="stylesheet" href="/style/debug.css"> -->
	<link rel="stylesheet" href="/style/cover.css">
	<link rel="stylesheet" href="/style/login.css">
	<!-- <script type="importmap">
		{
			"imports": {
				"three": "/library/three/build/three.module.min.js"
 			}
		}
    </script>
	<script defer type="module" src="/source/brand.js"></script> -->
	<script async src="/source/login.js"></script>
	<title>Ça Roule | Page d'accueil</title>
</head>

<body>
<div class="cover">
	<?php include "header.php"?>
	<div class="main-utility">
		<div class="search-form">
			<div class="top">
				<button>Tous</button>
				<button>Neuf</button>
				<button>Occasion</button>
			</div>
			<div class="bot">
				<button>Marque</button>
				<button>Modèle</button>
				<div class="inline-input">
					<label for="budget">Budget :</label>
					<input id="budget" type="number"></input>
				</div>
				<button id="cover-search">Rechercher<img class="icon" src="/asset/2d/icon/search.svg" alt=""></svg></button>
			</div>
		</div>
		<button>Ou vouliez-vous déposer une annonce ?</button>
	</div>
</div>
<?php include "brand.html" ?>
<main>
	<div id="featured">
		<p class="center-text">Slide promotionnelle pour les ventes promues.</p>
	</div>
	<!-- <div id="publish">
		<p class="center-text">C'est le moment de vendre !</p>
		<button>Déposer une annonce</button>
	</div> -->
</main>
<?php include "footer.html" ?>
</body>

</html>
