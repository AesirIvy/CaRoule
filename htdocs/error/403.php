<!DOCTYPE html>
<html lang="fr">

<meta charset="utf-8">
<meta name="color-scheme" content="dark">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="/source/style/error.css">
<title>Ça Roule | Erreur 403</title>

<img src="/asset/image/stop-sign.avif"></img>
<div>
	<h1>Erreur 403</h1>
	<p>Autorisation insuffisante pour accéder à la page :
		<code><?= $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"] ?></code>
	</p>
</div>
