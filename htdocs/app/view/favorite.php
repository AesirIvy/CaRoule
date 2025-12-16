<?php
include $_SERVER['DOCUMENT_ROOT'] . "/app/util/global.php";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes favoris</title>


    <link rel="stylesheet" href="/source/style/master.css">
    <link rel="stylesheet" href="/source/style/header.css">
    <link rel="stylesheet" href="/source/style/footer.css">
    <link rel="stylesheet" href="/source/style/favorite.css">

    
</head>
<body>

<?php include rpath("/source/hypertext/header.html") ?>

<h1 class="favorites-title">Mes favoris</h1>

<div class="favorites-container">

    <div class="car-card">
        <img src="asset/image/car1.jpg" alt="Peugeot 208">
        <h3>Peugeot 208</h3>
        <div class="card-footer">
            <button class="detail-btn">Détail</button>
            <button class="favorite-btn">Retirer</button>
        </div>
    </div>

    <div class="car-card">
        <img src="asset/image/car2.jpg" alt="Renault Clio">
        <h3>Renault Clio</h3>
        <div class="card-footer">
            <button class="detail-btn">Détail</button>
            <button class="favorite-btn">Retirer</button>
        </div>
    </div>

    <div class="car-card">
        <img src="asset/image/car3.jpg" alt="BMW Série 3">
        <h3>BMW Série 3</h3>
        <div class="card-footer">
            <button class="detail-btn">Détail</button>
            <button class="favorite-btn">Retirer</button>
        </div>
    </div>

    <div class="car-card">
        <img src="asset/image/car4.jpg" alt="Tesla Model 3">
        <h3>Tesla Model 3</h3>
        <div class="card-footer">
            <button class="detail-btn">Détail</button>
            <button class="favorite-btn">Retirer</button>
        </div>
    </div>

    <div class="car-card">
        <img src="asset/image/car5.jpg" alt="Audi A4">
        <h3>Audi A4</h3>
        <div class="card-footer">
            <button class="detail-btn">Détail</button>
            <button class="favorite-btn">Retirer</button>
        </div>
    </div>

    <div class="car-card">
        <img src="asset/image/car6.jpg" alt="Volkswagen Golf">
        <h3>Volkswagen Golf</h3>
        <div class="card-footer">
            <button class="detail-btn">Détail</button>
            <button class="favorite-btn">Retirer</button>
        </div>
    </div>

    <div class="car-card">
        <img src="asset/image/car7.jpg" alt="Mercedes Classe C">
        <h3>Mercedes Classe C</h3>
        <div class="card-footer">
            <button class="detail-btn">Détail</button>
            <button class="favorite-btn">Retirer</button>
        </div>
    </div>

</div>

<?php include rpath("/source/hypertext/footer.html") ?>

<script src="asset/script/main.js"></script>
</body>
</html>
