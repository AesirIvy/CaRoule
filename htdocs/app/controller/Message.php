<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";

class MessagingService
{
	private $con;

	public function __construct()
	{
		$ini = parse_ini_file(rpath("/config.ini"));
		$this->con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);
	}

	public function add()
	{
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}
		$user_dir = "user/{$_SESSION['UID']}/";

		$dirs = ['image', 'video', 'document'];
		foreach ($dirs as $dir) {
			if (!is_dir($user_dir . $dir)) {
				mkdir($user_dir . $dir, 0775, true);
			}
		}

		$uploaded_files = ["doc" => [], "img" => [], "vid" => []];

		if (!empty($_FILES['doc']['name'][0])) {
			foreach ($_FILES['doc']['tmp_name'] as $key => $tmp_name) {
				if ($_FILES['doc']['error'][$key] === UPLOAD_ERR_OK) {
					$file_name = uniqid(more_entropy: true) . '_' . $_FILES['doc']['name'][$key];
					if (move_uploaded_file($tmp_name, $user_dir . "document/" . $file_name)) {
						$uploaded_files["doc"][] = $file_name;
					}
				}
			}
		}

		if (!empty($_FILES['img']['name'][0])) {
			foreach ($_FILES['img']['tmp_name'] as $key => $tmp_name) {
				if ($_FILES['img']['error'][$key] === UPLOAD_ERR_OK) {
					$file_name = uniqid(more_entropy: true) . '_' . $_FILES['img']['name'][$key];
					if (move_uploaded_file($tmp_name, $user_dir . "image/" . $file_name)) {
						$uploaded_files["img"][] = $file_name;
					}
				}
			}
		}

		if (!empty($_FILES['vid']['name'][0])) {
			foreach ($_FILES['vid']['tmp_name'] as $key => $tmp_name) {
				if ($_FILES['vid']['error'][$key] === UPLOAD_ERR_OK) {
					$file_name = uniqid(more_entropy: true) . '_' . $_FILES['vid']['name'][$key];
					if (move_uploaded_file($tmp_name, $user_dir . "document/" . $file_name)) {
						$uploaded_files["vid"] = $file_name;
					}
				}
			}
		}

		$msg_text = $_POST['txt'] ?? '';

		$stmt = $this->con->prepare("INSERT INTO MMS(sender_email, chat_id, msg_text) VALUES (?, ?, ?)");
		$stmt->bind_param("sis", $_SESSION["UID"], $_SESSION["chat"]["id"], $msg_text);
		$stmt->execute();
		$mms_id = $this->con->insert_id;
		foreach ($uploaded_files as $category => $files) {
			foreach ($files as $file) {
				$stmt = $this->con->prepare("INSERT INTO Attachment(mms_id, attachment_type, attachment_name) VALUES (?, ?, ?)");
				$stmt->bind_param("iss", $mms_id, $category, $file);
				$stmt->execute();
			}
		}
		$this->con->commit();
	}

	public function create_chat($seller_email, $buyer_email, $car_id)
	{
		$stmt = $this->con->prepare("SELECT id FROM Chat WHERE seller_email = ? AND buyer_email = ? AND car_id = ?");
		$stmt->bind_param("ssi", $seller_email, $buyer_email, $car_id);
		$result = $stmt->get_result();
		if ($result->num_rows) {
			$row = $result->fetch_assoc();
			return $row["id"];
		}

		$stmt = $this->con->prepare("INSERT INTO Chat(seller_email, buyer_email, car_id) VALUES (?, ?, ?)");
		$stmt->bind_param("ssi", $seller_email, $buyer_email, $car_id);
		$stmt->execute();
		$this->con->commit();
		return $this->con->insert_id;
	}

	public function get_user_chat($UID)
	{
		$res_seller = $this->con->query("SELECT id, is_active FROM Chat WHERE seller_email = '{$UID}'");
		$res_buyer = $this->con->query("SELECT id, is_active FROM Chat WHERE buyer_email = '{$UID}'");
		return ["seller" => $res_seller->fetch_assoc(), "buyer" => $res_buyer->fetch_assoc()];
	}

	public function get_interlocutor_profile($UID, $chat_id)
	{
		$res = $this->con->query("SELECT seller_email, buyer_email FROM Chat WHERE id = {$chat_id}");
		$res = $res->fetch_assoc();
		if ($res["seller_email"] === $UID) {
			$interlocutor_ID = $res["buyer_email"];
		} else {
			$interlocutor_ID = $res["seller_email"];
		}
		$res = $this->con->query("SELECT email, pp_path FROM user where email = '{$interlocutor_ID}'");
		return $res->fetch_assoc();
	}

	public function get_chat_info($UID, $from_seller)
	{
		$res = $from_seller
		? $this->con->query("SELECT c.id, c.is_active, u.username FROM Chat c INNER JOIN User u ON c.buyer_email = u.email WHERE c.seller_email = '{$UID}'")
		: $this->con->query("SELECT c.id, c.is_active, u.username FROM Chat c INNER JOIN User u ON c.seller_email = u.email WHERE c.buyer_email = '{$UID}'");
		return $res->fetch_all(MYSQLI_ASSOC);
	}

	public function get_chat_content($chat_id)
	{
		$res = $this->con->query("SELECT * FROM MMS WHERE chat_id = {$chat_id}");
		return $res->fetch_all(MYSQLI_ASSOC);
	}

	public function get_attachment($mms_id, $attachment_type)
	{
		$res = $this->con->query("SELECT attachment_name FROM Attachment WHERE mms_id = {$mms_id} AND attachment_type = '{$attachment_type}'");
		return $res->fetch_all(MYSQLI_ASSOC);
	}

	public function populate()
	{
		header("Content-Type: application/json");
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}
		$res = $this->con->query("SELECT send_at FROM MMS WHERE chat_id = {$_SESSION["chat"]["id"]} ORDER BY id DESC");
		echo json_encode($res->fetch_assoc());
	}
}
