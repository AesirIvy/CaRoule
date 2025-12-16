<?php
include $_SERVER['DOCUMENT_ROOT'] . "/app/helpers/global.php";
?>

<link rel="stylesheet" href="/source/style/footer.css">
<title>Ça Roule | Mentions légales</title>

<?php include rpath("/source/hypertext/header.html") ?>

<main>
<div>
	<h1>Mentions Légales du site Ça Roule</h1>
	<strong>Date de dernière mise à jour : 24 octobre 2025</strong>

<?php
echo "<strong>Date de dernière mise à jour : {$last_modified}</strong>";
echo "</div>";

echo "<p>Éditeur du site : Ça Roule SAS<br>Email : mail@ca-roule.rf.gd</p>";

foreach($article_arr as $row) {
        echo "<div>";
        echo "<h2>Article {$row["number"]} &mdash; {$row["header"]}</h2>";
        echo $row["content"];
        echo "</div>";
}
?>

</main>

<?php include rpath("/source/hypertext/footer.html") ?>
