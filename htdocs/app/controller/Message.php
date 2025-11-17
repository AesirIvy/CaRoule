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

	public function add($msg_text)
	{
		session_start();
		// $upload_dir = "/user/{$_SESSION["UID"]}";
		$stmt = $this->con->prepare("INSERT INTO MMS(sender_email, chat_id, msg_text) VALUES (?, ?, ?)");
		$stmt->bind_param("sis", $_SESSION["UID"], $_SESSION["current-chat"]["id"], $msg_text);
		$stmt->execute();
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
		$res = $this->con->query("SELECT attachment_path FROM Attachment WHERE mms_id = {$mms_id} AND attachment_type = '{$attachment_type}'");
		return $res->fetch_all(MYSQLI_ASSOC);
	}

	public function populate($chat_id, $chat_username)
	{
		session_start();
		$_SESSION["current-chat"] = ["id" => $chat_id, "username" => $chat_username];
		$res = $this->con->query("SELECT * FROM Chat WHERE chat_id = {$chat_id}");
		return $res->fetch_all(MYSQLI_ASSOC);
	}
}
