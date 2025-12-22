<div class="car-card">
	<img src="<?= $cover_picture["path"] ?>" alt="image de la voiture">
	<p class="card-title"><?= "{$favorite["make"]}<br>{$favorite["model"]}" ?></p>
	<div class="card-footer">
		<button class="detail-btn" onclick="location.href='/app/controller/publication.php?id=<?= $favorite["ad_id"] ?>'">Détail</button>
		<button class="favorite-btn" onclick="location.href='/app/controller/favorite.php?id=<?= $favorite["ad_id"] ?>'">Retirer</button>
	</div>
</div>
