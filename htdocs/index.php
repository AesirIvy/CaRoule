<?php include "include/global.php" ?>

<meta name="description" content="Site qui met en relation les clients avec les vendeurs d'automobiles.">
<link rel="stylesheet" href="/style/brand.css">
<link rel="stylesheet" href="/style/connect.css">
<link rel="stylesheet" href="/style/cover.css">
<!-- <script type="importmap">
	{
		"imports": {
			"three": "/library/three/build/three.module.min.js"
		}
	}
</script>
<script defer type="module" src="/source/brand.js"></script> -->
<script async src="/source/connect.js"></script>
<title>Ça Roule | Page d'accueil</title>

<?php include rpath("/include/header.html") ?>

<div class="cover">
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
<?php include "include/brand.html" ?>
<main>
	<div id="featured">
		<p class="center-text">Slide promotionnelle pour les ventes promues.</p>
	</div>
	<!-- <div id="publish">
		<p class="center-text">C'est le moment de vendre !</p>
		<button>Déposer une annonce</button>
	</div> -->
</main>
<?php include "include/footer.html" ?>
