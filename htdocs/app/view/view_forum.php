
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum / FAQ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 15px;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
        }
        .topic {
            border-bottom: 1px solid #ccc;
            padding: 10px 0;
        }
        .topic h3 {
            margin: 0;
        }
        {
            margin-top: 20px;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
        }
        button {
            background-color: #333;
            color: #fff;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
        }
        button:hover {
            background-color: #555;
        }
    </style>
</head>
<body>
    <header>
        <h1>Forum / FAQ</h1>
    </header>
    <div class="container">
        <h2>Sujets</h2>
        <div class="topic">
            <h3>Sujet 1 : Question 1</h3>
            <p>Message : blabla</p>
        </div>
        <div class="topic">
            <h3>Sujet 2 : Question 2</h3>
            <p>Message : blabla</p>
        </div>

        <h2>Ajouter un message</h2>
        <form>
            <input type="text" placeholder="Titre du sujet"  required>
            <textarea placeholder="Votre message" rows="5" required></textarea>
            <button type="submit" class="btn-submit">Publier</button>
        </form>
    </div>
</body>
</html>
