<?php include $_SERVER['DOCUMENT_ROOT'] . "/app/helpers/global.php" ?>

<meta name="description" content="Site qui met en relation les clients avec les vendeurs d'automobiles.">
<?php
	echo "<style>";
	include rpath("/source/style/cover.css");
	include rpath("/source/style/footer.css");
	echo "</style>";
?>
<link rel="stylesheet" href="/source/style/home.css">
<title>Ça Roule | Page d'accueil</title>

<?php
include rpath("/source/hypertext/header.html");
include rpath("/source/hypertext/cover.html");
?>

<main>
	<div id="featured">
		<p class="center-text">Slide promotionnelle pour les ventes promues.</p>
</main>
<?php include rpath("/source/hypertext/footer.html") ?>
