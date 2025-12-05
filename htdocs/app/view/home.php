<?php include $_SERVER['DOCUMENT_ROOT'] . "/app/util/global.php" ?>

<meta name="description" content="Site qui met en relation les clients avec les vendeurs d'automobiles.">
<?php
	echo "<style>";
	include rpath("/source/style/cover.css");
	include rpath("/source/style/footer.css");
	echo "</style>";
?>
<link rel="stylesheet" href="/source/style/home.css">
<title>Ça Roule | Page d'accueil</title>

<?php include rpath("/source/hypertext/header.html") ?>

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
				<button id="cover-search">Rechercher<img class="icon" src="/asset/image/icon/search.svg" alt=""></svg></button>
			</div>
		</div>
		<button>Ou vouliez-vous déposer une annonce ?</button>
	</div>
</div>
<main>
	<div id="featured">
		<p class="center-text">Slide promotionnelle pour les ventes promues.</p>
</main>
<?php include rpath("/source/hypertext/footer.html") ?>
