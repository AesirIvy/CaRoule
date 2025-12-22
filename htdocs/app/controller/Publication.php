<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";
require_once rpath("/app/model/database.php");
$ad_dbman = new DatabaseManager("Ad");
$picture_dbman = new DatabaseManager("Picture");

if (isset($_GET["id"])) {
	$ad = $ad_dbman->select("id", $_GET["id"]);
	$ad = $ad->fetch_assoc();
	$pictures = $picture_dbman->select("ad_id", $ad["id"]);
	include rpath("/app/view/ad.php");
	exit();
}

if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (isset($_SESSION["UID"])) {
	echo "<link rel='stylesheet' href='/source/style/publication.css'>";
	echo "<script defer src='/source/script/publication.js'></script>";
	echo "<title>Ça Roule | Éditeur d'annonce</title>";
	include rpath("/app/view/partial/header.php");
	include rpath("/source/hypertext/publication.html");
} else {
	echo "<title>Ça Roule</title>";
	echo "<link rel='stylesheet' href='/source/style/embording.css'>";
	include rpath("/app/view/partial/header.php");
	include rpath("/source/hypertext/embording.html");
}
