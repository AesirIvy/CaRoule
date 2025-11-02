<!DOCTYPE html>

<?php
require_once "helper.php";
session_start();
?>

<html lang="fr">
<meta charset="utf-8">
<meta name="color-scheme" content="dark light">
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
<?php include rpath("/asset/style/master.css") ?>
<?php // include rpath("/asset/style/debug.css") ?>
<?php
	if (isset($_SESSION["username"])) {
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

<script async src="/asset/script/main.js"></script>
