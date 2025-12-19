<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";
require_once rpath("/app/controller/Message.php");

$MessagingService = new MessagingService();
$chat_list = $MessagingService->get_user_chat($_SESSION["UID"]);
?>

<link rel="stylesheet" href="/source/style/messaging.css">
<script async src="/source/script/messaging.js"></script>

<?php include rpath("/source/hypertext/header.html") ?>

<title>ÇaRoule | Messagerie</title>

<main>
<div id="chatContainer">
	<div id="chat">
		<div id="chatBanner">
			<button class="selected" onclick="chatActivitySwitch(this, 'active')">Active</button>
			<button onclick="chatActivitySwitch(this, 'inactive')">Fermée</button>
		</div>
		<div id="chatList">
			<?php
				$MessagingService->populateChat($MessagingService->get_chat_info($_SESSION["UID"], TRUE));
				$MessagingService->populateChat($MessagingService->get_chat_info($_SESSION["UID"], FALSE));
			?>
		</div>
	</div>
</div>
<div id="chatConversation">
<?php
$MessagingService->populateConv();
include rpath("/source/hypertext/chat-bar.html");
?>
</div>
</main>
