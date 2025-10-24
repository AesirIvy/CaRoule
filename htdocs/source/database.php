<?php
$ini = parse_ini_file("config.ini");
$con = new mysqli($ini["servername"], $ini["username"], $ini["password"]);
if ($con->connect_error) {
	die("[ALERT] MySQL connection failed: " . $con->connect_error);
}
console_log("[INFO] MySQL connected successfully");

if ($con->query("CREATE DATABASE IF NOT EXISTS ". $ini["dbname"]) === FALSE) {
	die("[ALERT] database failed to be created");
}
console_log("[INFO] database created successfully");

$con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);

$con->query("CREATE TABLE IF NOT EXISTS Utilisateur (
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	nom VARCHAR(64) NOT NULL,
	est_entreprise BOOLEAN
)");

$con->query("CREATE TABLE IF NOT EXISTS Voiture (
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	est_occasion BOOLEAN NOT NULL,
	modèle VARCHAR(64),
	couleur VARCHAR(32),
	type_moteur VARCHAR(64),
	puissance_moteur SMALLINT UNSIGNED,
	accélération DECIMAL, #de 0 à 100 km/s
	nombre_place TINYINT UNSIGNED
)");

$con->query("CREATE TABLE IF NOT EXISTS Essence(
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	consommation DECIMAL
)");

$con->query("CREATE TABLE IF NOT EXISTS Électrique (
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	type_batterie VARCHAR(64),
	autonomie TINYINT, # en km (batterie pleine)
	consommation DECIMAL # kWh/100 km
)");

$con->query("CREATE TABLE IF NOT EXISTS Hybride (
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	est_rechargeable BOOLEAN NOT NULL,
	id_essence INT NOT NULL,
	id_électrique INT NOT NULL
)");
?>
