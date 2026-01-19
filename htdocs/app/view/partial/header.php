<link rel="stylesheet" href="/source/style/header.css">
<link rel="stylesheet" href="/source/style/connect.css">
<script async src="/source/script/connect.js"></script>

<header>

<div id="company">
	<a href="/">
		<img src="/asset/image/logo.svg" alt="Logo de « Ça Roule »"/>
	</a>
</div>

<div id="nav-tool">

<?php
if (isset($_SESSION["UID"])) {
	if ($_SESSION["is_admin"] == 1) {
    	include "nav_admin.html";
	} else {
		include "nav_user.html";
}
} else {
	include "nav_anonymous.html";
}
?>

</div>

</header>

<?php include rpath("/app/view/partial/chatbot.php"); ?>