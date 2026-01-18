<?php require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php"; ?>

<?php
function consume_result($connection) {
	do {
		if ($result = $connection->store_result()) $result->free();
	} while ($connection->more_results() && $connection->next_result());
}

try {
	$ini = parse_ini_file(rpath("/config.ini"));
	$con = new mysqli($ini["servername"], $ini["username"], $ini["password"]);
	if ($con->connect_error) {
		die("[ALERT] MySQL connection failed: {$con->connect_error}");
	}
	console_log("[INFO] MySQL connected successfully");

	if ($ini["demo"]) {
		$con->query("DROP DATABASE IF EXISTS {$ini["dbname"]}");
	}

	if ($con->query("CREATE DATABASE IF NOT EXISTS {$ini["dbname"]}") === false) {
		die("[ALERT] database failed to be created");
	}
	console_log("[INFO] database created successfully");

	$query = file_get_contents("database.sql");
	$con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);
	$con->multi_query($query);
	consume_result($con);

	$query = file_get_contents("tos.sql");
	$con->multi_query($query);
	consume_result($con);

	$query = file_get_contents("legal-notice.sql");
	$con->multi_query($query);
	consume_result($con);	


	echo "<p>Database has been successfully created, check it on <a href='http://localhost/phpmyadmin/'>phpMyAdmin</a></p>";

	if ($ini["demo"]) {
		$user_insert = "INSERT INTO User (email, username, password, is_admin, is_company)";
		$password = password_hash("777", PASSWORD_DEFAULT);
		$con->query("{$user_insert} VALUES ('limail', 'Lionel', '{$password}', TRUE, FALSE)");
		$password = password_hash("11", PASSWORD_DEFAULT);
		$con->query("{$user_insert} VALUES ('koenimail', 'Koenigsegg Automibive AB', '{$password}', FALSE, TRUE)");
		$query = file_get_contents("demo.sql");
		$con->multi_query($query);
		consume_result($con);
		$query = file_get_contents("ad.sql");
		$con->multi_query($query);
		consume_result($con);	
		echo "<p>Demo value as been inserted into the database.</p>";
	}


} catch (Exception $error) {
	echo $error;
}
?>
