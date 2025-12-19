<?php
// Vue pour afficher la liste des sujets
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum / FAQ</title>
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
            
            <div class="form-group">
                <label for="email">Votre email:</label>
                <input type="email" id="email" name="email" placeholder="votre@email.com" required>
            </div>
            
            <button type="submit" class="btn-submit">Créer le sujet</button>
        </form>
    </div>

    <footer>
        <div class="main-footer">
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
        <p>&copy; 2025 Forum. Tous droits réservés.</p>
    </footer>
</body>
</html>
