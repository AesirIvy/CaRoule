<?php
include $_SERVER['DOCUMENT_ROOT'] . "/app/util/global.php";
include rpath("/app/controller/Publication.php");

$controller = new Publication();
?>

<?php $controller->build(); ?>
