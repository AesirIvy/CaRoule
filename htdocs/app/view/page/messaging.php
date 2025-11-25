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
				echo "<button class='chat-select' onclick=\"syncChatSession('{$chat["id"]}', '{$username}')\">{$username}</button>";
			} else {
				echo "<button class='chat-select hidden' onclick=\"syncChatSession('{$chat["id"]}', '{$username}')\">{$username}</button>";
			}
		}
	}
?>

<link rel="stylesheet" href="/asset/style/messaging.css">
<script async src="/asset/script/messaging.js"></script>

<?php include rpath("/app/view/partial/header.html") ?>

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
	if (isset($_SESSION["chat"]["id"]))
	{
		echo "<div id='inbox-header'>";
		$interlocutor = $MessagingService->get_interlocutor_profile($_SESSION["UID"], $_SESSION["chat"]["id"]);
		if ($interlocutor["pp_path"] === "/asset/image/default.jpg") {
			echo "<img class='pp' alt='interlocutor profile picture' src='{$interlocutor["pp_path"]}'>";
		} else {
			echo "<img class='pp' alt='interlocutor profile picture' src='/user/{$interlocutor["email"]}/image/{$interlocutor["pp_path"]}'>";
		}
		echo $_SESSION["chat"]["username"];
		echo "</div>";
		echo "<div id='inbox'>";
		foreach ($MessagingService->get_chat_content($_SESSION["chat"]["id"]) as $msg)
		{
			if ($msg["sender_email"] === $_SESSION["UID"]) {
				echo "<div class='self'><div class='MMS'>";
			} else {
				echo "<div class='external'><div class='MMS'>";
			}
			foreach ($MessagingService->get_attachment($msg["id"], "doc") as $attachment)
			{
				echo "<a download href='/user/{$msg["sender_email"]}/document/{$attachment["attachment_name"]}'>";
				echo "<img class='icon' src='/asset/image/icon/document.svg' alt='{$attachment["attachment_name"]}'></a>";
			}
			foreach ($MessagingService->get_attachment($msg["id"], "img") as $attachment)
			{
				echo "<img src='/user/{$msg["sender_email"]}/image/{$attachment["attachment_name"]}' alt='{$attachment["attachment_name"]}'>";
			}
			foreach ($MessagingService->get_attachment($msg["id"], "vid") as $attachment)
			{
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
	}
	else
	{
		include rpath("/app/view/partial/convholder.html");
		exit;
	}
?>
<div id="cmd">
	<form id="input-bar" method="POST" enctype="multipart/form-data">
		<button type="button" onclick="unrollSendOption()"><img class="icon" src="/asset/image/icon/plus.svg" alt=""></button>
		<div id="input-option" class="hidden">
			<label>
				<img class="file-upload-icon" src="/asset/image/icon/doc.svg">
				<input id="input-document" class="included" type="file" accept=".doc, .docx, .htm, .html, .odt, .pdf, .ppt, .pptx, .txt" name="document" multiple>
			</label>
			<label>
				<img class="file-upload-icon" src="/asset/image/icon/img.svg">
				<input id="input-image" class="included" type="file" accept="image/*" name="image" multiple>
			</label>
			<label>
				<img class="file-upload-icon" src="/asset/image/icon/vid.svg">
				<input id="input-video" class="included" type="file" accept="video/*" name="video" multiple>
			</label>
		</div>
		<textarea id="input-message" class="included" rows="1" maxlength="65536" placeholder="Entrez un message"></textarea>
		<button type="button" onclick="sendMessage()"><img class="icon" style="transform: rotateY(0.5turn)" src="/asset/image/icon/send.svg" alt=""></button>
	</form>
</div>
</div>
</main>
