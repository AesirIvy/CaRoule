<div class="topic-detail">
	<h2><?php echo htmlspecialchars($topic['title']); ?></h2>
	<div class="topic-meta">
		<span class="author">Par : <strong><?php echo htmlspecialchars($topic['author_email']); ?></strong></span>
		<span class="date"><?php echo htmlspecialchars($topic['created_at']); ?></span>
	</div>
</div>

<h3>Réponses (<?= $responses->num_rows ?>)</h3>

<?php if($responses->num_rows == 0): ?>
	<p class="no-responses">Aucune réponse pour le moment. Soyez le premier à répondre !</p>
<?php else: ?>
	<div class="responses-list">
		<?php foreach($responses as $response): ?>
			<div class="response">
				<div class="response-header">
					<div class="user-info">
						<div>
							<strong><?php echo htmlspecialchars($response['author_email']); ?></strong>
							<span class="date"><?php echo htmlspecialchars($response['created_at']); ?></span>
						</div>
					</div>
				</div>
				<div class="response-content">
					<p><?php echo nl2br(htmlspecialchars($response['content'])); ?></p>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
<?php endif; ?>

<hr>

<h3>Ajouter une réponse</h3>
<form method="POST" <?= "action='?action=add_response&id={$topic["id"]}'" ?> class="form-response">
	<input type="hidden" name="topic_id" value="<?php echo htmlspecialchars($topic['id']); ?>">

	<?php if (!isset($_SESSION["UID"])) { include rpath("/source/hypertext/email-request.html"); } ?>

	<div class="form-group">
		<label for="content">Votre réponse:</label>
		<textarea id="content" name="content" placeholder="Votre réponse..." rows="5" required></textarea>
	</div>

	<button type="submit" class="btn-submit">Publier la réponse</button>
</form>

<div class="button-group">
	<a href="?action=index" class="btn-back">Retour aux sujets</a>
</div>
