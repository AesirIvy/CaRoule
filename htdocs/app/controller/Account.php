<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";

class AccountManager
{
	private $con;

	public function __construct()
	{
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}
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

	public function pp() {
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}
		$user_dir = "user/{$_SESSION['UID']}/";
		if (!is_dir($user_dir . "image")) {
			mkdir($user_dir . "image", 0775, true);
		}

		$uploaded_file = "";

		if (!empty($_FILES['img']['name'])) {
			$tmp_name = $_FILES['img']['tmp_name'];
			if ($_FILES['img']['error'] === UPLOAD_ERR_OK) {
				$file_name = uniqid(more_entropy: true) . '_' . $_FILES['img']['name'];
				if (move_uploaded_file($tmp_name, $user_dir . "image/" . $file_name)) {
					$uploaded_file = $file_name;
				}
			}
		}
		$stmt = $this->con->prepare("UPDATE User SET pp_path = ? WHERE email = ?");
		$stmt->bind_param("ss", $uploaded_file, $_SESSION["UID"]);
		$stmt->execute();
	}
}
