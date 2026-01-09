<link rel="stylesheet" href="/source/style/header.css">
<link rel="stylesheet" href="/source/style/connect.css">
<script async src="/source/script/connect.js"></script>

<header class="flex ctr sb">

<div id="company">
	<a href="/">
		<img src="/asset/image/logo.svg" alt="Logo de « Ça Roule »"/>
	</a>
</div>

<div id="nav-tool" class="flex">

<?php
if (isset($_SESSION["UID"])) {
	include "nav_user.html";
} else {
	include "nav_anonymous.html";
}
?>

</div>

</header>
