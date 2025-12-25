<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";
require_once rpath("/app/model/database.php");
$topicDataManager = new DatabaseManager("Forum_Topic");
$responseDataManager = new DatabaseManager("Forum_Response");

if (isset($_GET["action"])) {
	if ($_GET["action"] === "create_topic") {
		$author_email = isset($_POST["author_email"]) ? $_POST["author_email"] : $_SESSION["UID"];
		$topicDataManager->insert([htmlspecialchars($_POST["title"]), $author_email]);
	} else if ($_GET["action"] === "add_response") {
		$author_email = isset($_POST["author_email"]) ? $_POST["author_email"] : $_SESSION["UID"];
		$responseDataManager->insert([$_POST["content"], $_POST["topic_id"], $author_email]);
	}
}
?>

<link rel="stylesheet" href="/source/style/footer.css">
<link rel="stylesheet" href="/source/style/forum.css">
<title>Ça Roule | Forum</title>

<?php
include rpath("/app/view/partial/header.php");
?>

<main class="ctr">
<div id='container' class='flex col'>

<?php
if (isset($_GET["action"]) && in_array($_GET["action"], ["add_response", "show"])) {
	$topic = $topicDataManager->select("id", $_GET["id"]);
	$topic = $topic->fetch_assoc();
	$responses = $responseDataManager->select("all");
	include rpath("/app/view/forum_detail.php");
} else {
	$topics = $topicDataManager->select("all");
	echo "<h2>Sujets du Forum</h2>";
	if (!$topics) {
		echo "<p class='no-topics'>Aucun sujet pour le moment. Soyez le premier à en créer un !</p>";
	} else {
		foreach ($topics as $topic) {
			echo "<a class='topic topic-link' href='?action=show&id={$topic["id"]}'>";
			echo "<h3>";
			echo htmlspecialchars($topic["title"]);
			echo "</h3>";
			echo "<div class='flex sb'>";
			echo "<span class='topic-author'>Par " . htmlspecialchars($topic["author_email"]) . "</span>";
			echo "<span class='topic-date'>{$topic["created_at"]}</span>";
			echo "</div>";
			echo "</a>";
		}
	}
	include rpath("/app/view/forum_add.php");
}
?>

</div>
</main>

<?php
include rpath("/source/hypertext/footer.html");
?>
