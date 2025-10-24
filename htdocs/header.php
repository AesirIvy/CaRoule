<header>

<div id="company">
	<a href="/">
		<img src="/asset/2d/logo.avif" alt="Logo de « Ça Roule »"/>
	</a>
</div>
<div id="nav-tool">

<?php echo ($account) ?
"<button>
	<span>Mes Notifs</span>
	<img class='icon' src='/asset/2d/icon/bell.svg' alt=''>
</button>
<button>
	<span>Mes Favoris</span>
	<img class='icon' src='/asset/2d/icon/heart.svg' alt=''>
</button>
<button>
	<span>Mon Profile</span>
	<img class='icon' src='/asset/2d/icon/user.svg' alt=''>
</button>
" :
"<button onclick='login()'>
	<span>Mon Profile</span>
	<img class='icon' src='/asset/2d/icon/user.svg' alt=''>
</button>"
?>

</div>

</header>
