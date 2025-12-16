<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/helpers/helper.php";

class MessagingService
{
	private $con;

	public function __construct() {
		$ini = parse_ini_file(rpath("/config.ini"));
		$this->con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);
	}

        public function add() {
                if (session_status() === PHP_SESSION_NONE) { session_start(); }

                $uploaded_files = ["doc" => [], "img" => [], "vid" => []];
                $this->appendFile("doc", "document", $uploaded_files);
                $this->appendFile("img", "image", $uploaded_files);
                $this->appendFile("vid", "video", $uploaded_files);

		$msg_text = $_POST['txt'] ?? '';

		$stmt = $this->con->prepare("INSERT INTO MMS(sender_email, chat_id, msg_text) VALUES (?, ?, ?)");
		$stmt->bind_param("sis", $_SESSION["UID"], $_SESSION["chat"]["id"], $msg_text);
		$stmt->execute();
		$mms_id = $this->con->insert_id;
		foreach ($uploaded_files as $category => $files) {
			foreach ($files as $file) {
				$stmt = $this->con->prepare("INSERT INTO Attachment(mms_id, type, name) VALUES (?, ?, ?)");
				$stmt->bind_param("iss", $mms_id, $category, $file);
				$stmt->execute();
			}
		}
	}

	public function create_chat($seller_email, $buyer_email, $car_id) {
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

        public function get_user_chat($UID) {
                $seller_stmt = $this->con->prepare("SELECT id, is_active FROM Chat WHERE seller_email = ?");
                $seller_stmt->bind_param("s", $UID);
                $seller_stmt->execute();
                $res_seller = $seller_stmt->get_result();

                $buyer_stmt = $this->con->prepare("SELECT id, is_active FROM Chat WHERE buyer_email = ?");
                $buyer_stmt->bind_param("s", $UID);
                $buyer_stmt->execute();
                $res_buyer = $buyer_stmt->get_result();

                return ["seller" => $res_seller->fetch_assoc(), "buyer" => $res_buyer->fetch_assoc()];
        }

        public function get_interlocutor_profile($UID, $chat_id) {
                $chat_stmt = $this->con->prepare("SELECT seller_email, buyer_email FROM Chat WHERE id = ?");
                $chat_stmt->bind_param("i", $chat_id);
                $chat_stmt->execute();
                $chat_res = $chat_stmt->get_result()->fetch_assoc();
                $interlocutor_ID = ($chat_res["seller_email"] === $UID) ? $chat_res["buyer_email"] : $chat_res["seller_email"];

                $user_stmt = $this->con->prepare("SELECT email, pp_path, is_company FROM User WHERE email = ?");
                $user_stmt->bind_param("s", $interlocutor_ID);
                $user_stmt->execute();
                return $user_stmt->get_result()->fetch_assoc();
        }

        public function get_chat_info($UID, $from_seller) {
                $query = $from_seller
                ? "SELECT c.id, c.is_active, u.username FROM Chat c INNER JOIN User u ON c.buyer_email = u.email WHERE c.seller_email = ?"
                : "SELECT c.id, c.is_active, u.username FROM Chat c INNER JOIN User u ON c.seller_email = u.email WHERE c.buyer_email = ?";
                $stmt = $this->con->prepare($query);
                $stmt->bind_param("s", $UID);
                $stmt->execute();
                return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }

        public function get_chat_content($chat_id) {
                $stmt = $this->con->prepare("SELECT * FROM MMS WHERE chat_id = ?");
                $stmt->bind_param("i", $chat_id);
                $stmt->execute();
                return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }

        public function get_attachment($mms_id, $type) {
                $stmt = $this->con->prepare("SELECT name FROM Attachment WHERE mms_id = ? AND type = ?");
                $stmt->bind_param("is", $mms_id, $type);
                $stmt->execute();
                return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }

        public function get_last_msg_timestamp() {
                if (session_status() === PHP_SESSION_NONE) { session_start(); }
                header("Content-Type: application/json");
                if (!isset($_SESSION["chat"]["id"])) { return json_encode("{ send_at: 0 }"); }

                $stmt = $this->con->prepare("SELECT send_at FROM MMS WHERE chat_id = ? ORDER BY id DESC LIMIT 1");
                $stmt->bind_param("i", $_SESSION["chat"]["id"]);
                $stmt->execute();
                return json_encode($stmt->get_result()->fetch_assoc());
        }

        private function appendFile($type, $folder, &$uploaded_files) {
                if (empty($_FILES[$type]['name'][0])) { return; }

		$user_dir = "user/{$_SESSION['UID']}";
		if (!is_dir("{$user_dir}/{$folder}")) { mkdir("{$user_dir}/{$folder}", 0775, true); }

		foreach ($_FILES[$type]['tmp_name'] as $key => $tmp_name) {
			if ($_FILES[$type]['error'][$key] !== UPLOAD_ERR_OK) { continue; }
			$file_name = uniqid(more_entropy: true) . '_' . $_FILES[$type]['name'][$key];
			if (move_uploaded_file($tmp_name, "{$user_dir}/{$folder}/{$file_name}")) {
				$uploaded_files[$type][] = $file_name;
			}
		}
	}
}
