<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";

class Publication {
	public function build() {
		if (session_status() === PHP_SESSION_NONE) { session_start(); }
		if (isset($_SESSION["UID"])) {
			echo "<link rel='stylesheet' href='/source/style/publication.css'>";
			echo "<script defer src='/source/script/publication.js'></script>";
			echo "<title>Ça Roule | Éditeur d'annonce</title>";
			include rpath("/source/hypertext/header.html");
			include rpath("/source/hypertext/publication.html");
		} else {
			echo "<link rel='stylesheet' href='/source/style/embording.css'>";
			include rpath("/source/hypertext/header.html");
			include rpath("/source/hypertext/embording.html");
		}
	}
}
