<?php
	require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";
	require_once rpath("/app/controller/Message.php");

	$MessagingService = new MessagingService();
	$chat_list = $MessagingService->get_user_chat($_SESSION["UID"]);

	function populateChat($res)
	{
		if (!$res) return;
		foreach ($res as $chat)
		{
			$username = $chat["username"];
			if ($chat["is_active"]) {
				echo "<button class='chat-select' onclick=\"populateInbox('{$chat["id"]}', '{$username}')\">{$username}</button>";
			} else {
				echo "<button class='chat-select hidden' onclick=\"populateInbox('{$chat["id"]}', '{$username}')\">{$username}</button>";
			}
		}
	}
?>

<link rel="stylesheet" href="/asset/style/messaging.css">
<script async src="/asset/script/messaging.js"></script>

<?php include rpath("/app/view/partial/header.html") ?>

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
<?php
	if (isset($_SESSION["current-chat"]["id"]))
	{
		echo "<div id='inbox-header'>{$_SESSION["current-chat"]["username"]}</div>";
		echo "<div id='inbox'>";
		foreach ($MessagingService->get_chat_content($_SESSION["current-chat"]["id"]) as $msg)
		{
			if ($msg["sender_email"] === $_SESSION["UID"]) {
				echo "<div class='self'><div class='MMS'>";
			} else {
				echo "<div class='external'><div class='MMS'>";
			}
			if ($msg["img_path"])
			{
				echo "<img src='{$msg["img_path"]}'>";
			}
			else if ($msg["vid_path"])
			{
				echo "<video controls>";
				echo "<source src={$msg["vid_path"]}>";
				echo "</video>";
			}
			if ($msg["msg_text"]) {
				echo "<p>{$msg["msg_text"]}</p>";
			}
			echo "<p class='timestamp'>{$msg["send_at"]}</p>";
			echo "</div></div>";
			console_log($msg);
		}
		echo "</div>";
	}
	else
	{
		include rpath("/app/view/partial/convholder.html");
		exit;
	}
?>
<div id="cmd">
	<div id="input-bar">
		<input id="input-message" class="included" type="text" placeholder="Entrez un message"></input>
		<button onclick="sendMessage()"><img class="icon" src="/asset/image/icon/send.svg" alt=""></button>
	</div>
</div>
</main>
