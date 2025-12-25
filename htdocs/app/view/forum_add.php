<!-- Vue pour afficher la liste des sujets -->

<h2>Ajouter un Sujet</h2>
<form method="POST" action="?action=create_topic" class="form-add">
	<input type="text" id="title" name="title" placeholder="Titre du sujet" required>

	<?php
	if (!isset($_SESSION["UID"])) {
		echo "<input type='email' id='email' name='author_email' placeholder='votre@email.com' required>";
	}
	?>

	<button type="submit" class="btn-submit">Créer le sujet</button>
</form>
