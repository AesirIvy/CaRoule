<!DOCTYPE html>

<?php
require_once __DIR__ . "/helper.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<html lang="fr">
<meta charset="utf-8">
<meta name="color-scheme" content="dark light">
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
<?php
include rpath("/source/style/master.css");

$ini = parse_ini_file(rpath("/config.ini"));
if ($ini["debug"]) {
	include rpath("/source/style/debug.css");
}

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
