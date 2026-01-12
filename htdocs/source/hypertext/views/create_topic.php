<div class="form-topic">
    <h2>Créer un nouveau topic</h2>

    <?php if(isset($error)): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="/app/index.php?action=createTopic">
        <div class="form-group">
            <label for="title">Titre du topic :</label>
            <input type="text" id="title" name="title" required placeholder="Quel est votre question ou sujet ?">
        </div>

        <div class="form-group">
            <label for="email">Votre email :</label>
            <input type="email" id="email" name="email" required placeholder="votre@email.com">
        </div>

        <div class="button-group">
            <button type="submit" class="btn-submit">Créer le topic</button>
            <a href="/app/index.php?action=index" class="btn-back">Annuler</a>
        </div>
    </form>
</div>
