<?php include "include/helper.php" ?>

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

$con->query("CREATE TABLE IF NOT EXISTS User (
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	username VARCHAR(64) NOT NULL,
	pwd VARCHAR(256) NOT NULL,
	is_admin BOOLEAN DEFAULT FALSE,
	is_company BOOLEAN
)");

$con->query("CREATE TABLE IF NOT EXISTS Car (
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	is_used BOOLEAN NOT NULL,
	make VARCHAR(32),
	model VARCHAR(64),
	color VARCHAR(32),
	engine_type VARCHAR(64),
	engine_power SMALLINT UNSIGNED,
	acceleration DECIMAL, #de 0 à 100 km/s
	seat_number TINYINT UNSIGNED
)");

$con->query("CREATE TABLE IF NOT EXISTS Thermal (
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	consumption DECIMAL
)");

$con->query("CREATE TABLE IF NOT EXISTS Electric (
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	battery_type VARCHAR(64),
	battery_power INT UNSIGNED,
	consumption DECIMAL # kWh/100 km
)");

$con->query("CREATE TABLE IF NOT EXISTS Hybrid (
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	is_rechargeable BOOLEAN NOT NULL,
	id_thermal INT NOT NULL,
	id_electric INT NOT NULL
)");

$con->query("CREATE TABLE IF NOT EXISTS Channel (
	seller_id INT UNSIGNED,
	buyer_id INT UNSIGNED,
	is_active BOOLEAN DEFAULT TRUE
)");

$con->query("CREATE TABLE IF NOT EXISTS Multimedia (
	sender_id INT UNSIGNED,
	msg_text TEXT,
	img_blob TEXT
)")
?>
