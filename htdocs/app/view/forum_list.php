<!-- Vue pour afficher la liste des sujets -->

<div class="container">

<h2>Sujets du Forum</h2>

<?php if(empty($topics)): ?>
	<p class="no-topics">Aucun sujet pour le moment. Soyez le premier à en créer un !</p>
<?php else: ?>
	<?php foreach($topics as $topic): ?>
		<div class="topic">
			<div class="topic-header">
				<h3><a href="?action=show&id=<?php echo htmlspecialchars($topic['id_Topic']); ?>">
					<?php echo htmlspecialchars($topic['title']); ?>
				</a></h3>
				<span class="topic-author">Par <?php echo htmlspecialchars($topic['username']); ?></span>
				<span class="topic-date"><?php echo htmlspecialchars($topic['created_at']); ?></span>
			</div>
		</div>
	<?php endforeach; ?>
<?php endif; ?>

<hr>

<h2>Ajouter un Sujet</h2>
<form method="POST" action="?action=createTopic" class="form-topic">
	<div class="form-group">
		<label for="title">Titre du sujet:</label>
		<input type="text" id="title" name="title" placeholder="Titre du sujet" required>
	</div>

<?php
if (!isset($_SESSION["UID"])) {
	echo "<div class='form-group'>";
	echo "<label for='email'>Votre email:</label>";
	echo "<input type='email' id='email' name='email' placeholder='votre@email.com' required>";
	echo "</div>";
}
?>

	<button type="submit" class="btn-submit">Créer le sujet</button>
</form>

</div>
