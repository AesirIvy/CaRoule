<?php
	require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";
	require_once rpath("/app/controller/Message.php");

	$MessagingService = new MessagingService();
	$channel_list = $MessagingService->get_user_channel($_SESSION["UID"]);

	function populateChannel($res)
	{
		if (!$res) return;
		foreach ($res as $channel)
		{
			$username = $channel["username"];
			if ($channel["is_active"]) {
				echo "<button class='channel-select' onclick=\"populateInbox('{$channel["id"]}', '{$username}')\">{$username}</button>";
			} else {
				echo "<button class='channel-select hidden' onclick=\"populateInbox('{$channel["id"]}', '{$username}')\">{$username}</button>";
			}
		}
	}
?>

<link rel="stylesheet" href="/asset/style/messaging.css">
<script async src="/asset/script/messaging.js"></script>

<?php include rpath("/app/view/partial/header.html") ?>

<main>
<div id="channel-container">
	<div id="channel">
		<div class="channel-banner">
			<button onclick="channelActivitySwitch('active')">Active</button>
			<button onclick="channelActivitySwitch('inactive')">Fermée</button>
		</div>
		<?php
			populateChannel($MessagingService->get_channel_info($_SESSION["UID"], TRUE));
			populateChannel($MessagingService->get_channel_info($_SESSION["UID"], FALSE));
		?>
	</div>
	<div class="channel-banner">
		<button onclick="toggleChannelView(this)">&lt;</button>
	</div>
</div>
<?php
	if (isset($_SESSION["current-channel"]))
	{
		echo "<div id='inbox-header'>{$_SESSION["current-channel"]}</div>";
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
		<button onclick="sendMessage()"><img class="icon" src="/asset/2d/icon/send.svg" alt=""></button>
	</div>
</div>
</main>
