<?php
include $_SERVER['DOCUMENT_ROOT'] . "/app/util/global.php";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes favoris</title>

    <!-- CSS principaux -->
    <link rel="stylesheet" href="/source/style/master.css">
    <link rel="stylesheet" href="/source/style/header.css">
    <link rel="stylesheet" href="/source/style/footer.css">

    <!-- CSS spécifique à cette page -->
    <style>
        .favorites-title {
            text-align: center;
            margin: 30px 0;
            font-size: 2em;
            color: #333;
        }

        .favorites-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin: 0 auto 40px auto;
            max-width: 1000px;
            padding: 0 20px;
        }

        .car-card {
            border: 1px solid #ccc;
            border-radius: 8px;
            width: 180px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background-color: #fff;
            transition: transform 0.2s ease;
            padding: 10px;
        }

        .car-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .car-card img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .car-card h3 {
            margin: 5px 0;
            font-size: 1.1em;
        }

        .car-card .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
        }

        .card-footer button.detail-btn {
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 5px 10px;
            cursor: pointer;
            font-size: 0.9em;
        }

        .card-footer button.detail-btn:hover {
            background-color: #0056b3;
        }

        .favorite-btn {
            background: none;
            border: none;
            font-size: 1.2em;
            cursor: pointer;
            color: red;
        }

        .favorite-btn:hover {
            transform: scale(1.2);
        }
    </style>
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
