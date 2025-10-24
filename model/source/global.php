<!DOCTYPE html>
<?php
include "source/helper.php";

$ini = parse_ini_file("config.ini");
$con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);

// find a way to store the client sessions if they chose it
// currentlty unsaved -> need reconnection
$account = NULL;
?>
<html lang="fr">

<style>
<?php include "master.css" ?>
</style>

<script async src="/main.js"></script>
