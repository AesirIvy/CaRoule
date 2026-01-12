<div class="forum-list">
    <div class="forum-header">
        <h2>Forum - Tous les topics</h2>
        <a href="/app/index.php?action=createTopic" class="btn-submit">+ Créer un topic</a>
    </div>

    <?php if(empty($topics)): ?>
        <div class="no-topics">
            <p>Aucun topic pour le moment. Soyez le premier à en créer un !</p>
        </div>
    <?php else: ?>
        <div class="topics-container">
            <?php foreach($topics as $topic): ?>
                <div class="topic">
                    <div class="topic-header">
                        <div>
                            <h3>
                                <a href="/app/index.php?action=show&id=<?php echo $topic['id_Topic']; ?>">
                                    <?php echo htmlspecialchars($topic['title']); ?>
                                </a>
                            </h3>
                            <div class="topic-meta">
                                <span class="topic-author">
                                    Par <strong><?php echo htmlspecialchars($topic['username']); ?></strong>
                                </span>
                                <span class="topic-date">
                                    <?php echo date('d/m/Y à H:i', strtotime($topic['created_at'])); ?>
                                </span>
                                <span class="response-count">
                                    <?php echo $topic['response_count']; ?> réponse<?php echo $topic['response_count'] > 1 ? 's' : ''; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    .forum-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2em;
        flex-wrap: wrap;
        gap: 1em;
    }

    .forum-header h2 {
        margin: 0;
    }

    .topics-container {
        display: flex;
        flex-direction: column;
        gap: 1em;
    }

    .response-count {
        color: #3338d2;
        font-weight: bold;
    }
</style>
