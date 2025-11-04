<?php include $_SERVER['DOCUMENT_ROOT'] . "/app/util/global.php" ?>

<link rel="stylesheet" href="/asset/style/messaging.css">
<script async src="/asset/style/messaging.js"></script>

<?php include rpath("/app/view/partial/header.html") ?>

<main>
<div id="channel-container">
	<div id="channel">
		<p>canal ouvert</p>
	</div>
	<button onclick="toggleChannelView(this)"><</button>
</div>
<div id="inbox-header"></div>
<div id="inbox"></div>
<div id="cmd">
	<div id="input-bar">
		<input class="included" type="text" placeholder="Entrez un message"></input>
		<button><img class="icon" src="/asset/2d/icon/send.svg" alt=""></button>
	</div>
</div>
</main>
