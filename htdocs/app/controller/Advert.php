<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";
require_once rpath("/app/model/database.php");
require_once rpath("/app/util/store_file.php");

class Advert {
	private $ad_dbman;

	public function __construct() {
		$this->ad_dbman = new DatabaseManager("Ad");
		$this->picture_dbman = new DatabaseManager("Picture");
	}

	public function add() {
		if (session_status() === PHP_SESSION_NONE) { session_start(); }
		$uploaded_images = [];
		store_file("image", $uploaded_images);
		$values = [
			$_SESSION["UID"], $_POST["make"], $_POST["model"], $_POST["transmission"], $_POST["description"],
			$_POST["original_price"]
			];
		$ad_id = $this->ad_dbman->insert($values);
		foreach ($uploaded_images as $image) {
			$this->picture_dbman->insert([$image, $ad_id]);
		}
	}
}
