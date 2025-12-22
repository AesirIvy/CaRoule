<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";
require_once rpath("/app/model/database.php");

function find_last_modified($array) {
	$last_modified = 0;
	foreach($array as $row) {
		$last_modified = $row["last_modified"] > $last_modified ? $row["last_modified"] : $last_modified;
	}
	return $last_modified;
}

function get_clause($table, $number) {
	$dbman = new DatabaseManager($table);
	$res = $number < 0
		? $dbman->select_ordered("number")
		: $res = $dbman->select("number", $number);
	return $res->fetch_all(MYSQLI_ASSOC);
}

if (isset($_GET["clause"])) {
	echo "<link rel='stylesheet' href='/source/style/footer.css'>";
	if ($_GET["clause"] == "ToS") {
		echo "<title>Ça Roule | Conditions d'utilisation</title>";
		include rpath("/app/view/partial/header.php");
		echo "<main>";
		$article_arr = get_clause("ToS", -1);
		$last_modified = find_last_modified($article_arr);
		echo "<div><h1>Mentions Légales du site Ça Roule</h1>";
		echo "<strong>Date de dernière mise à jour : {$last_modified}</strong></div>";
	} else {
		echo "<title>Ça Roule | Mentions légales</title>";
		include rpath("/app/view/partial/header.php");
		echo "<main>";
		$article_arr = get_clause("Legal_Notice", -1);
		$last_modified = find_last_modified($article_arr);
		echo "<div><h1>Conditions Générales d'Utilisation du site Ça Roule</h1>";
		echo "<strong>Date de dernière mise à jour : {$last_modified}</strong></div>";
		echo "<p>Éditeur du site : Ça Roule SAS<br>Email : mail@ca-roule.rf.gd</p>";
	}

	foreach($article_arr as $row) {
		echo "<div>";
		echo "<h2>Article {$row["number"]} &mdash; {$row["header"]}</h2>";
		echo $row["content"];
		echo "</div>";
	}
	echo "</main>";

	include rpath("/source/hypertext/footer.html");
	exit();
}
?>

<link rel="stylesheet" href="/source/style/admin.css">
<script defer src="/source/script/admin.js"></script>
<title>Ça Roule | Panneau d'administration</title>

<?php include rpath("/app/view/partial/header.php") ?>

<main>
<nav>
	<button class="irreversible">Modifier les FAQs</button>
	<button class="irreversible">Modifier les conditions d'utilisation</button>
	<button class="irreversible">Modifier les mentions légales</button>
</nav>
<div id="result">
</div>
</main>
