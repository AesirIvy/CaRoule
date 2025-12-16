<?php
include $_SERVER['DOCUMENT_ROOT'] . "/app/helpers/global.php";
?>

<link rel="stylesheet" href="/source/style/footer.css">
<title>Ça Roule | Conditions générales</title>

<?php include rpath("/source/hypertext/header.html") ?>

<main>
<div>
	<h1>Conditions Générales d'Utilisation du site Ça Roule</h1>

<?php
echo "<strong>Date de dernière mise à jour : {$last_modified}</strong>";
echo "</div>";

foreach($article_arr as $row) {
        echo "<div>";
        echo "<h2>Article {$row["number"]} &mdash; {$row["header"]}</h2>";
        echo $row["content"];
        echo "</div>";
}
?>

</main>

<?php include rpath("/source/hypertext/footer.html") ?>
