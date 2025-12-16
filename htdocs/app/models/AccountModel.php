<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/helpers/helper.php";

class AccountManager
{
	private $con;

	public function __construct()
	{
		if (session_status() === PHP_SESSION_NONE) { session_start(); }
		$ini = parse_ini_file(rpath("/config.ini"));
		$this->con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);
	}

	public function get_account_info()
	{
		$stmt = $this->con->prepare("SELECT * FROM User WHERE email = ?");
		$stmt->bind_param("s", $_SESSION["UID"]);
		$stmt->execute();
		return $stmt->get_result()->fetch_assoc();
	}

	public function get_ad_count()
	{
		$stmt = $this->con->prepare("SELECT COUNT (*) FROM Ad WHERE seller_email = ?");
		$stmt->bind_param("s", $_SESSION["UID"]);
		$stmt->execute();
		return $stmt->get_result()->fetch_assoc();
	}

	public function modify_account_info($field, $datum)
	{
		$stmt = $this->con->prepare("UPDATE USER SET {$field} = ? WHERE email = ?");
		$stmt->bind_param("ss", $datum, $_SESSION["UID"]);
		$stmt->execute();
	}

        public function update_profile_picture($file_name) {
                $stmt = $this->con->prepare("UPDATE User SET pp_path = ? WHERE email = ?");
                $stmt->bind_param("ss", $file_name, $_SESSION["UID"]);
                $stmt->execute();
        }
}
