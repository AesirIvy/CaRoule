<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";
?>

<link rel="stylesheet" href="/source/style/footer.css">
<link rel="stylesheet" href="/source/style/forum.css">
<title>Ça Roule | Forum</title>

<?php
include rpath("/app/view/partial/header.php");

switch($type) {
	case "list":
	include rpath("/app/view/forum_list.php");
	break;

	case "detail":
	include rpath("/app/view/forum_detail.php");
	break;

	default:
	include rpath("/app/view/forum.php");
	break;
}

include rpath("/source/hypertext/footer.html");
?>

</html>
