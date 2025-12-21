<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";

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
