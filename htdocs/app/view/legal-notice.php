<?php
include $_SERVER['DOCUMENT_ROOT'] . "/app/util/global.php";
require_once rpath("/app/controller/Admin.php");
$controller = new AdminPanel();
?>

<link rel="stylesheet" href="/source/style/footer.css">
<title>Ça Roule | Mentions légales</title>

<?php include rpath("/source/hypertext/header.html") ?>

<main>
<div>
	<h1>Mentions Légales du site Ça Roule</h1>
	<strong>Date de dernière mise à jour : 24 octobre 2025</strong>

<?php
$article_arr = $controller->get_clause("LegalNotice", -1);
echo "<strong>Date de dernière mise à jour : {$controller->find_last_modified($article_arr)}</strong>";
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
