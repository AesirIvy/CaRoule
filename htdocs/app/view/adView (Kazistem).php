<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";

echo "<style>";
include rpath("/source/style/footer.css");
echo "</style>";
?>

<link rel="stylesheet" href="/source/style/ad.css">
<script async src="/source/script/ad.js"></script>

<title>Ça Roule | Annonce de voiture</title>

<?php include rpath("/source/hypertext/header.html") ?>

<main>
<?php if ($ad): ?>
    <h1><?= htmlspecialchars($ad["make"]) ?> <?= htmlspecialchars($ad["model"]) ?></h1>
    <p>Vendu par <?= htmlspecialchars($ad["seller_email"]) ?></p>

    <div class="carousel">
        <div class="carousel-track">
            <?php 
            $images = $ad['images'] ?? [];
            foreach ($images as $img): ?>
                <img src="<?= htmlspecialchars($img) ?>" alt='image annonce'>
            <?php endforeach; ?>
        </div>        
        <button class="prev">&#10094;</button>
        <button class="next">&#10095;</button>
    </div>

    <div class="contact_desc_line">
        <div class="Description_encadre">
            <?= nl2br(htmlspecialchars($ad["description"])) ?>
        </div>

        <form method="POST">
            <button class="Bouton_contact">Contacter</button>
        </form>
    </div>  
<?php else: ?>
    <p>L'annonce n'existe pas.</p>
<?php endif; ?>  
</main>

<?php include rpath("/source/hypertext/footer.html") ?>