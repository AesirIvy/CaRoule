<?php
include $_SERVER['DOCUMENT_ROOT'] . "/app/util/global.php";
require_once rpath("/app/controller/Admin.php");
$controller = new AdminPanel();
?>

<link rel="stylesheet" href="/source/style/footer.css">
<title>Ça Roule | Conditions générales</title>

<?php include rpath("/source/hypertext/header.html") ?>

<main>
<h1>Conditions Générales d'Utilisation du site Ça Roule</h1>
<strong>Date de dernière mise à jour : 24 octobre 2025</strong>

<?php
$article_arr = $controller->get_ToS(-1);
foreach($article_arr as $row) {
	echo "<h2>Article {$row["number"]} &mdash; {$row["header"]}</h2>";
	echo $row["content"];
}
?>

</main>

<?php include rpath("/source/hypertext/footer.html") ?>
