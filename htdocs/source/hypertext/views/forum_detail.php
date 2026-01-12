<div class="forum-detail">
    <!-- Topic -->
    <div class="topic-detail">
        <h2><?php echo htmlspecialchars($data['title']); ?></h2>
        <div class="topic-meta">
            <span class="author">Par <strong><?php echo htmlspecialchars($data['username']); ?></strong></span>
            <span class="date"><?php echo date('d/m/Y à H:i', strtotime($data['created_at'])); ?></span>
        </div>

        <!-- Boutons d'action -->
        <div class="button-group">
            <a href="/app/index.php?action=index" class="btn-back">← Retour à la liste</a>
            <?php if($current_email && $controller->isTopicOwner($data['id_Topic'], $current_email)): ?>
                <a href="/app/index.php?action=deleteTopic&id=<?php echo $data['id_Topic']; ?>" 
                   class="btn-delete" 
                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce topic ?');">
                   Supprimer le topic
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Réponses -->
    <h3>Réponses (<?php echo count($data['responses']); ?>)</h3>

    <?php if(empty($data['responses'])): ?>
        <div class="no-responses">
            <p>Aucune réponse pour le moment. Soyez le premier à répondre !</p>
        </div>
    <?php else: ?>
        <div class="responses-list">
            <?php foreach($data['responses'] as $response): ?>
                <div class="response">
                    <div class="response-header">
                        <div class="user-info">
                            <div>
                                <strong><?php echo htmlspecialchars($response['username']); ?></strong>
                                <div class="date"><?php echo date('d/m/Y à H:i', strtotime($response['created_at'])); ?></div>
                            </div>
                        </div>
                        <?php if($current_email && $controller->isResponseOwner($response['id_Response_Forum'], $current_email)): ?>
                            <a href="/app/index.php?action=deleteResponse&id=<?php echo $response['id_Response_Forum']; ?>&topic_id=<?php echo $data['id_Topic']; ?>" 
                               class="btn-delete-small"
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette réponse ?');">
                               ✕
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="response-content">
                        <p><?php echo nl2br(htmlspecialchars($response['content'])); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Formulaire de réponse -->
    <div class="form-response">
        <h3>Ajouter une réponse</h3>
        
        <?php if(isset($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="/app/index.php?action=addResponse">
            <input type="hidden" name="id_Topic" value="<?php echo $data['id_Topic']; ?>">

            <div class="form-group">
                <label for="email">Votre email :</label>
                <input type="email" id="email" name="email" required placeholder="votre@email.com">
            </div>

            <div class="form-group">
                <label for="content">Votre réponse :</label>
                <textarea id="content" name="content" rows="6" required placeholder="Écrivez votre réponse..."></textarea>
            </div>

            <button type="submit" class="btn-submit">Publier la réponse</button>
        </form>
    </div>
</div>

<style>
    .button-group {
        display: flex;
        gap: 1em;
        flex-wrap: wrap;
        margin-top: 1em;
    }

    .btn-delete {
        background-color: #d32f2f;
    }

    .btn-delete:hover {
        background-color: #b71c1c;
    }

    .btn-delete-small {
        background-color: #d32f2f;
        color: #fff;
        border: none;
        padding: 5px 10px;
        cursor: pointer;
        border-radius: 3px;
        font-size: 0.9em;
        text-decoration: none;
    }

    .btn-delete-small:hover {
        background-color: #b71c1c;
    }

    .response-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1em;
    }

    .user-info div div.date {
        font-size: 0.85em;
        color: #999;
        margin-top: 3px;
    }
</style>
