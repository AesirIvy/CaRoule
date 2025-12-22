<?php
include $_SERVER['DOCUMENT_ROOT'] . "/app/util/global.php";
require_once rpath("/app/model/database.php");
$favorite_dbman = new DatabaseManager("Favorite");
$picture_dbman = new DatabaseManager("Picture");

if (isset($_GET["id"])) {
	$favorite_dbman->delete("ad_id", $_GET["id"]);
}
?>

<title>Mes favoris</title>

<link rel="stylesheet" href="/source/style/footer.css">
<link rel="stylesheet" href="/source/style/favorite.css">

<script defer src="/source/script/favorite.js"></script>

<?php include rpath("/app/view/partial/header.php") ?>

<main>

<h1 class="favorites-title">Mes favoris</h1>

<div class="favorites-container">
<?php
$favorites = $favorite_dbman->select("user_email", $_SESSION["UID"]);
foreach($favorites as $favorite) {
	$pictures = $picture_dbman->select("ad_id", $favorite["ad_id"]);
	$cover_picture = $pictures->fetch_assoc();
	include rpath("/app/view/favorite_card.php");
}
?>
</div>

</main>

<?php include rpath("/source/hypertext/footer.html") ?>
