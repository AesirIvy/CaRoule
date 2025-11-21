<?php require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php"; ?>

<?php
try {
	$ini = parse_ini_file(rpath("/config.ini"));
	$con = new mysqli($ini["servername"], $ini["username"], $ini["password"]);
	if ($con->connect_error) {
		die("[ALERT] MySQL connection failed: {$con->connect_error}");
	}
	console_log("[INFO] MySQL connected successfully");

	if ($ini["demo"]) {
		$con->query("DROP DATABASE {$ini["dbname"]}");
	}

	if ($con->query("CREATE DATABASE IF NOT EXISTS {$ini["dbname"]}") === false) {
		die("[ALERT] database failed to be created");
	}
	console_log("[INFO] database created successfully");

	$con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);

	$con->query("CREATE TABLE IF NOT EXISTS User (
		email VARCHAR(256) PRIMARY KEY,
		username VARCHAR(64) NOT NULL,
		password VARCHAR(256) NOT NULL,
		pp_path VARCHAR(256) DEFAULT '/asset/image/default_pp.jpg',
		is_admin BOOLEAN DEFAULT FALSE,
		is_company BOOLEAN
	)");

	$con->query("CREATE TABLE IF NOT EXISTS Ad (
		id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
		seller_email VARCHAR(256) NOT NULL,
		content TEXT,
		is_used BOOLEAN NOT NULL,
		mileage INT UNSIGNED,
		make VARCHAR(32),
		model VARCHAR(64),
		color VARCHAR(32),
		body_type VARCHAR(64),
		transmission VARCHAR(64),
		engine_type VARCHAR(64),
		engine_power SMALLINT UNSIGNED, # en kW
		drive_type VARCHAR(64),
		door_number TINYINT UNSIGNED,
		seat_number TINYINT UNSIGNED,
		direct_CO2_emission DECIMAL, # en g/km
		curb_weight DECIMAL, # en kg
		fuel_type VARCHAR(32),
		fuel_consumption DECIMAL, # en L/km
		battery_type VARCHAR(64),
		battery_capacity DECIMAL, # en kWh
		electric_range SMALLINT UNSIGNED, # en km
		ac_chargin_time SMALLINT UNSIGNED, # en min
		FOREIGN KEY (seller_email) REFERENCES User(email) ON DELETE CASCADE
	)");

	$con->query("CREATE TABLE IF NOT EXISTS Picture (
		ad_id INT UNSIGNED AUTO_INCREMENT,
		picture_path VARCHAR(256),
		FOREIGN KEY (ad_id) REFERENCES Ad(id) ON DELETE CASCADE
	)");

	$con->query("CREATE TABLE IF NOT EXISTS Favorite (
		seller_id VARCHAR(256),
		ad_id INT UNSIGNED,
		FOREIGN KEY(seller_id) REFERENCES User(id) ON DELETE CASCADE,
		FOREIGN KEY(ad_id) REFERENCES Ad(id) ON DELETE CASCADE
	)");

	$con->query("CREATE TABLE IF NOT EXISTS Chat (
		id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
		ad_id INT UNSIGNED NOT NULL,
		seller_email VARCHAR(256),
		buyer_email VARCHAR(256),
		is_active BOOLEAN DEFAULT TRUE,
		FOREIGN KEY (ad_id) REFERENCES Ad(id),
		FOREIGN KEY (seller_email) REFERENCES User(email),
		FOREIGN KEY (buyer_email) REFERENCES User(email)
	)");

	$con->query("CREATE TABLE IF NOT EXISTS MMS (
		id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
		sender_email VARCHAR(256),
		chat_id INT UNSIGNED,
		msg_text TEXT,
		send_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
		is_read BOOLEAN DEFAULT FALSE,
		FOREIGN KEY (sender_email) REFERENCES User(email) ON DELETE CASCADE,
		FOREIGN KEY (chat_id) REFERENCES Chat(id) ON DELETE CASCADE
	)");

	$con->query("CREATE TABLE IF NOT EXISTS Attachment (
		mms_id INT UNSIGNED,
		attachment_type VARCHAR(32),
		attachment_path VARCHAR(256),
		FOREIGN KEY (mms_id) REFERENCES MMS(id) ON DELETE CASCADE
	)");

	$con->query("CREATE TABLE IF NOT EXISTS FAQ (
		question VARCHAR(512) PRIMARY KEY,
		answer TEXT
	)");

	echo "<p>Database has been successfully created, check it on <a href='http://localhost/phpmyadmin/'>phpMyAdmin</a></p>";

	if ($ini["demo"]) {
		$user_insert = "INSERT INTO User (email, username, password, is_admin, is_company)";
		$password = password_hash("777", PASSWORD_DEFAULT);
		$con->query("{$user_insert} VALUES ('limail', 'Lionel', '{$password}', TRUE, FALSE)");
		$password = password_hash("11", PASSWORD_DEFAULT);
		$con->query("{$user_insert} VALUES ('koenimail', 'Koenigsegg Automibive AB', '{$password}', FALSE, TRUE)");
		$mms_insert = "INSERT INTO MMS (sender_email, chat_id, msg_text)";
		$con->multi_query(<<<EOD
INSERT INTO Ad (id, seller_email, is_used, make, model) VALUES (1, 'koenimail', FALSE, 'Koenigsegg', 'Agera RS');
INSERT INTO Chat (id, ad_id, seller_email, buyer_email) VALUES (1, 1, 'koenimail', 'limail');
{$mms_insert} VALUES ('limail', 1, 'Oh, hi!');
{$mms_insert} VALUES ('koenimail', 1, "Bonjour et bienvenue chez Koenigsegg Automotive AB.\nComment puis-je vous assister aujourd'hui ?");
{$mms_insert} VALUES ('limail', 1, "Je voudrai celui, svp.");
INSERT INTO Attachment (mms_id, attachment_type, attachment_path) VALUES (3, 'img', "koenigsegg-agera-rs.png")
EOD);
		echo "<p>Demo value as been inserted into the database.</p>";
	}
} catch (Exception $error) {
	echo $error;
}
?>
