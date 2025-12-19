<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";
require_once rpath("/app/controller/adController(Kazistem).php");

// on exécute d'abord le traitement éventuel
handleContact();

// puis on affiche la page
showAdPage();