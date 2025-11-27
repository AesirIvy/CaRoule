<!DOCTYPE html>

<?php
require_once "helper.php";
session_start();
?>

<html lang="fr">
<meta charset="utf-8">
<meta name="color-scheme" content="dark light">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preload" as="font" type="font/woff2" href="/asset/font/DejaVuLGCSans.woff2" crossorigin>

<style>
<?php include rpath("/source/style/master.css") ?>
<?php
	// include rpath("/source/style/debug.css")
?>

<?php
	if (isset($_SESSION["UID"])) {
		echo PHP_EOL, "
.user-only { display: flex }
.guess-only { display: none !important; }";
	} else {
		echo PHP_EOL, "
.user-only { display: none !important; }
.guess-only { display: flex }";
	}
?>

</style>

<script async src="/source/script/main.js"></script>
