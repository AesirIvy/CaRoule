<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";
require_once rpath("/app/controller/Message.php");

$MessagingService = new MessagingService();
$chat_list = $MessagingService->get_user_chat($_SESSION["UID"]);

function populateChat($res) {
	if (!$res) return;
	foreach ($res as $chat) {
		$username = $chat["username"];
		$class = $chat["is_active"]
			? "chat-select"
			: "chat-select hidden";
		echo "<button class='{$class}' onclick=\"syncChatSession('{$chat["id"]}', '{$username}')\">{$username}</button>";
	}
}

function manageProfileDisplay($email, $pp_path, $is_company) {
	$class = $is_company ? "pp" : "pp pp-user";
	$src = $pp_path === "/asset/image/default_pp.jpg"
		? $pp_path
		: "/user/{$email}/image/{$pp_path}";
	echo "<img class='{$class}' alt='interlocutor profile picture' src='{$src}'>";
}
?>

<link rel="stylesheet" href="/source/style/messaging.css">
<script async src="/source/script/messaging.js"></script>

<?php include rpath("/source/hypertext/header.html") ?>

<title>ÇaRoule | Messagerie</title>

<main>
<div id="chat-container">
	<div id="chat">
		<div class="chat-banner">
			<button onclick="chatActivitySwitch('active')">Active</button>
			<button onclick="chatActivitySwitch('inactive')">Fermée</button>
		</div>
		<?php
			populateChat($MessagingService->get_chat_info($_SESSION["UID"], TRUE));
			populateChat($MessagingService->get_chat_info($_SESSION["UID"], FALSE));
		?>
	</div>
	<div class="chat-banner">
		<button onclick="toggleChatView(this)">&lt;</button>
	</div>
</div>
<div id="chatConversation">
<?php
if (isset($_SESSION["chat"]["id"])) {
	echo "<div id='inbox-header'>";
	$interlocutor = $MessagingService->get_interlocutor_profile($_SESSION["UID"], $_SESSION["chat"]["id"]);
	manageProfileDisplay($interlocutor["email"], $interlocutor["pp_path"], $interlocutor["is_company"]);
	echo $_SESSION["chat"]["username"];
	echo "</div>";
	echo "<div id='inbox'>";
	foreach ($MessagingService->get_chat_content($_SESSION["chat"]["id"]) as $msg) {
		if ($msg["sender_email"] === $_SESSION["UID"]) {
			echo "<div class='self'><div class='MMS'>";
		} else {
			echo "<div class='external'><div class='MMS'>";
		}
		foreach ($MessagingService->get_attachment($msg["id"], "doc") as $attachment) {
			echo "<a download href='/user/{$msg["sender_email"]}/document/{$attachment["attachment_name"]}'>";
			echo "<img class='icon' src='/asset/image/icon/document.svg' alt='{$attachment["attachment_name"]}'></a>";
		}
		foreach ($MessagingService->get_attachment($msg["id"], "img") as $attachment) {
			echo "<img src='/user/{$msg["sender_email"]}/image/{$attachment["attachment_name"]}' alt='{$attachment["attachment_name"]}'>";
		}
		foreach ($MessagingService->get_attachment($msg["id"], "vid") as $attachment) {
			echo "<video controls>";
			echo "<source src='/user/{$msg["sender_email"]}/video/{$attachment["attachment_name"]}'>";
			echo "</video>";
		}
		if ($msg["msg_text"]) {
			echo nl2br("<p>{$msg["msg_text"]}</p>");
		}
		echo "<p class='timestamp'>{$msg["send_at"]}</p>";
		echo "</div></div>";
	}
	echo "</div>";
} else {
	include rpath("/source/hypertext/convholder.html");
	exit();
}

include rpath("/source/hypertext/message-input.html");
?>
</div>
</main>
