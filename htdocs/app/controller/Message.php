<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/helper.php";
require_once rpath("/app/model/database.php");

class MessagingService {
	private $con;
	private $chat_dbman;
	private $mms_dbman;

	public function __construct() {
		$ini = parse_ini_file(rpath("/config.ini"));
		$this->con = new mysqli($ini["servername"], $ini["username"], $ini["password"], $ini["dbname"]);
		$this->chat_dbman = new DatabaseManager("Chat");
		$this->mms_dbman = new DatabaseManager("MMS");
	}

	public function add() {
		if (session_status() === PHP_SESSION_NONE) { session_start(); }

		$uploaded_files = ["document" => [], "image" => [], "video" => []];
		foreach ($uploaded_files as $type => $files) {
			if (!empty($_FILES[$type]['name'][0])) {
				$uploaded_files = $this->appendFile($type, $uploaded_files);
			}
		}

		$msg_text = $_POST['text'] ?? '';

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
		$res_seller = $this->con->query("SELECT id, is_active FROM Chat WHERE seller_email = '{$UID}'");
		$res_buyer = $this->con->query("SELECT id, is_active FROM Chat WHERE buyer_email = '{$UID}'");
		return ["seller" => $res_seller->fetch_assoc(), "buyer" => $res_buyer->fetch_assoc()];
	}

	public function get_interlocutor_profile($UID, $chat_id) {
		$res = $this->con->query("SELECT seller_email, buyer_email FROM Chat WHERE id = {$chat_id}");
		$res = $res->fetch_assoc();
		$interlocutor_ID = ($res["seller_email"] === $UID) ? $res["buyer_email"] : $res["seller_email"];
		$res = $this->con->query("SELECT email, pp_path, is_company FROM user where email = '{$interlocutor_ID}'");
		return $res->fetch_assoc();
	}

	public function get_chat_info($UID, $from_seller) {
		$res = $from_seller
		? $this->con->query("SELECT c.id, c.is_active, u.username FROM Chat c INNER JOIN User u ON c.buyer_email = u.email WHERE c.seller_email = '{$UID}'")
		: $this->con->query("SELECT c.id, c.is_active, u.username FROM Chat c INNER JOIN User u ON c.seller_email = u.email WHERE c.buyer_email = '{$UID}'");
		return $res->fetch_all(MYSQLI_ASSOC);
	}

	public function get_attachment($mms_id, $type) {
		$query = "SELECT name FROM Attachment WHERE mms_id = {$mms_id} AND type = '{$type}'";
		$res = $this->con->query($query);
		return $res->fetch_all(MYSQLI_ASSOC);
	}

	public function get_last_msg_timestamp() {
		if (session_status() === PHP_SESSION_NONE) { session_start(); }
		header("Content-Type: application/json");
		if (!isset($_SESSION["chat"]["id"])) { exit(json_encode("{ send_at: 0 }")); }
		$res = $this->con->query("SELECT send_at FROM MMS WHERE chat_id = {$_SESSION["chat"]["id"]} ORDER BY id DESC");
		exit(json_encode($res->fetch_assoc()));
	}

	public function populateChat($res) {
		if (!$res) return;
		foreach ($res as $chat) {
			$username = $chat["username"];
			$class = $chat["is_active"] ? "chat-select" : "chat-select hidden";
			echo "<button class='{$class}' onclick=\"syncChatSession('{$chat["id"]}', '{$username}')\">{$username}</button>";
		}
	}

	public function send_page() {
		require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";
		if (session_status() === PHP_SESSION_NONE) { session_start(); }
		$chat_list = $this->get_user_chat($_SESSION["UID"]);
?>
		<link rel="stylesheet" href="/source/style/messaging.css">
		<script async src="/source/script/messaging.js"></script>

		<?php include rpath("/app/view/partial/header.php") ?>

		<title>ÇaRoule | Messagerie</title>

		<main>
		<div id="chatContainer" class="flex sb">
			<div id="chat" class="flex col">
				<div id="chatBanner" class="flex ctr sa">
					<button class="selected" onclick="chatActivitySwitch(this, 'active')">Active</button>
					<button onclick="chatActivitySwitch(this, 'inactive')">Fermée</button>
				</div>
				<div id="chatList">
					<?php
						$this->populateChat($this->get_chat_info($_SESSION["UID"], TRUE));
						$this->populateChat($this->get_chat_info($_SESSION["UID"], FALSE));
					?>
				</div>
			</div>
		</div>
		<div id="chatConversation" class="flex col">
<?php
		if (!isset($_SESSION["chat"]["id"])) {
			include rpath("/source/hypertext/convholder.html");
			return;
		}

		echo "<div id='inboxHeader' class='flex'>";
		$interlocutor = $this->get_interlocutor_profile($_SESSION["UID"], $_SESSION["chat"]["id"]);
		[$class, $src] = manageProfileDisplay($interlocutor["email"], $interlocutor["pp_path"], $interlocutor["is_company"]);
		echo "<img class='{$class}' alt='interlocutor profile picture' src='{$src}'>";
		echo "<p>{$_SESSION["chat"]["username"]}</p>";
		echo "</div>";
		echo "<div id='inbox' class='flex col'>";
		$chat_messages = $this->mms_dbman->select("chat_id", $_SESSION["chat"]["id"])->fetch_all(MYSQLI_ASSOC);
		foreach ($chat_messages as $msg) {
			if ($msg["sender_email"] === $_SESSION["UID"]) {
				echo "<div class='self'><div class='MMS'>";
			} else {
				echo "<div class='external'><div class='MMS'>";
			}
			foreach ($this->get_attachment($msg["id"], "document") as $attachment) {
				echo "<a download href='/user/{$msg["sender_email"]}/document/{$attachment["name"]}'>";
				echo "<img class='icon' src='dicon/document.svg' alt='{$attachment["name"]}'></a>";
			}
			foreach ($this->get_attachment($msg["id"], "image") as $attachment) {
				echo "<img src='/user/{$msg["sender_email"]}/image/{$attachment["name"]}' alt='{$attachment["name"]}'>";
			}
			foreach ($this->get_attachment($msg["id"], "video") as $attachment) {
				echo "<video controls>";
				echo "<source src='/user/{$msg["sender_email"]}/video/{$attachment["name"]}'>";
				echo "</video>";
			}
			if ($msg["msg_text"]) {
				echo nl2br("<p>{$msg["msg_text"]}</p>");
			}
			echo "<p class='timestamp'>{$msg["send_at"]}</p>";
			echo "</div></div>";
		}
		echo "</div>";

		include rpath("/source/hypertext/chat-bar.html");

		echo "</div></main>";
	}

	public function update_chat() {
		if (session_status() === PHP_SESSION_NONE) { session_start(); }
		$_SESSION["chat"] = ["id" => $_POST["chat_id"], "username" => $_POST["chat_username"]];
	}

	private function appendFile($type, $uploaded_files) {
		foreach ($_FILES[$type]["tmp_name"] as $key => $tmp_name) {
			if ($_FILES[$type]['error'][$key] !== UPLOAD_ERR_OK) { continue; }
			$file_name = uniqid(more_entropy: true) . '_' . $_FILES[$type]['name'][$key];
			if (move_uploaded_file($tmp_name, rpath("/user/{$_SESSION["UID"]}/{$type}/{$file_name}"))) {
				$uploaded_files[$type][] = $file_name;
			}
		}
		return $uploaded_files;
	}
}
