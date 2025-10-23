<header>

<div id="company">
	<img src="/asset/2d/logo.png" alt="Logo de « Ça Roule »"/>
</div>
<div class="nav-tool">

<?php if ($account) echo "
<div class='button' id='notification'>
	<button>Mes Notifs</button>
	<img class='icon' src='/asset/2d/icon/bell.svg' alt=''>
</div>
<div class='button' id='favorite'>
	<button>Mes Favoris</button>
	<img class='icon' src='/asset/2d/icon/heart.svg' alt=''>
</div>";
?>

<div class="button" id="user">
	<button onclick="login()">Mon Profile</button>
	<img class="icon" src="/asset/2d/icon/user.svg" alt="">
</div>

</div>

</header>
