<!-- Vue pour afficher la liste des sujets -->

<h2>Ajouter un Sujet</h2>
<form method="POST" action="?action=create_topic" class="form-topic">
	<div class="form-group">
		<label for="title">Titre du sujet:</label>
		<input type="text" id="title" name="title" placeholder="Titre du sujet" required>
	</div>

	<?php if (!isset($_SESSION["UID"])) { include rpath("/source/hypertext/email-request.html"); } ?>

	<button type="submit" class="btn-submit">Créer le sujet</button>
</form>
