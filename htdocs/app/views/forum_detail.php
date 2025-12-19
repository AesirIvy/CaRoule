<?php
// Vue pour afficher un sujet avec ses réponses
$topic = isset($data['topic']) ? $data['topic'] : null;
$responses = isset($data['responses']) ? $data['responses'] : [];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($topic['title'] ?? 'Sujet'); ?> - Forum</title>
    <link href="header.css" rel="stylesheet">
    <link href="footer.css" rel="stylesheet">
    <link href="style_forum.css" rel="stylesheet">
    <style>
        :root {
            --back-color: #f4f4f4;
            --front-color: #fff;
            --front-color-highlight: #fff;
            --red: #667eea;
            --red-highlight: #5568d3;
        }
    </style>
</head>
<body>
    <header>
        <div id="company">
            <h1>Forum</h1>
        </div>
        <nav id="nav-tool">
            <a href="?action=index">Accueil</a>
        </nav>
    </header>
    
    <div class="container">
        <?php if($topic): ?>
            <div class="topic-detail">
                <h2><?php echo htmlspecialchars($topic['title']); ?></h2>
                <div class="topic-meta">
                    <span class="author">Par: <strong><?php echo htmlspecialchars($topic['username']); ?></strong></span>
                    <span class="date"><?php echo htmlspecialchars($topic['created_at']); ?></span>
                </div>
            </div>

            <h3>Réponses (<?php echo count($responses); ?>)</h3>
            
            <?php if(empty($responses)): ?>
                <p class="no-responses">Aucune réponse pour le moment. Soyez le premier à répondre !</p>
            <?php else: ?>
                <div class="responses-list">
                    <?php foreach($responses as $response): ?>
                        <div class="response">
                            <div class="response-header">
                                <div class="user-info">
                                    <div>
                                        <strong><?php echo htmlspecialchars($response['username']); ?></strong>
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
            <form method="POST" action="?action=addResponse" class="form-response">
                <input type="hidden" name="id_Topic" value="<?php echo htmlspecialchars($topic['id_Topic']); ?>">
                
                <div class="form-group">
                    <label for="email">Votre email:</label>
                    <input type="email" id="email" name="email" placeholder="votre@email.com" required>
                </div>
                
                <div class="form-group">
                    <label for="content">Votre réponse:</label>
                    <textarea id="content" name="content" placeholder="Votre réponse..." rows="5" required></textarea>
         div class="main-footer">
            <h1>Forum</h1>
            <div class="sub-footer-right">
                <div>
                    <p class="margin-bottom"><strong>À propos</strong></p>
                    <p>Plateforme de discussion</p>
                </div>
                <div>
                    <p class="margin-bottom"><strong>Contacts</strong></p>
                    <p>support@forum.com</p>
                </div>
            </div>
        </div>
        <       </div>
                
                <button type="submit" class="btn-submit">Publier la réponse</button>
            </form>

            <div class="button-group">
                <a href="?action=index" class="btn-back">Retour aux sujets</a>
            </div>

        <?php else: ?>
            <p class="error">Sujet non trouvé.</p>
            <a href="?action=index" class="btn-back">Retour aux sujets</a>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2025 Forum. Tous droits réservés.</p>
    </footer>
</body>
</html>
