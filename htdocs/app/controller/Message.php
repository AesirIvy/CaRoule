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
		$res = ($from_seller)
		? $this->con->query("SELECT c.id, c.is_active, u.username FROM Chat c INNER JOIN User u ON c.buyer_email = u.email WHERE c.seller_email = '{$UID}'")
		: $this->con->query("SELECT c.id, c.is_active, u.username FROM Chat c INNER JOIN User u ON c.seller_email = u.email WHERE c.buyer_email = '{$UID}'");
		return $res->fetch_all(MYSQLI_ASSOC);
	}

	public function populate($chat_id, $chat_username)
	{
		session_start();
		$_SESSION["current-chat"] = $chat_username;
		$res = $this->con->query("SELECT * FROM MMS m INNER JOIN Chat c ON m.chat_id = c.id WHERE c.id = '{$chat_id}'");
		return $res->fetch_all(MYSQLI_ASSOC);
	}
}
?>
