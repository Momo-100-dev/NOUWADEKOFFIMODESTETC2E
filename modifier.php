<?php
require_once("connectBD.php");


$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    header("Location: ajouter.php");
    exit();
}


$req = $data->prepare("SELECT * FROM exercice WHERE id=?");
$req->execute([$id]);
$exercice = $req->fetch(PDO::FETCH_ASSOC);


if (isset($_POST['modifier'])) {
    $titre = $_POST['titre'];
    $auteur = $_POST['auteur'];
    $date = $_POST['date_pub'];

    $update = $data->prepare("UPDATE exercice SET titre=?, auteur=?, date_creation=? WHERE id=?");
    $update->execute([$titre, $auteur, $date, $id]);

    header("Location: ajouter.php?success=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'exercice</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #666;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box; /* Évite que l'input dépasse */
        }
        input:focus {
            border-color: #007BFF;
            outline: none;
            box-shadow: 0 0 5px rgba(0,123,255,0.2);
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s;
        }
        button:hover {
            background-color: #218838;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #007BFF;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Modifier l'exercice</h2>
    
    <form method="POST">
        <div class="form-group">
            <label>Titre</label>
            <input type="text" name="titre" value="<?= htmlspecialchars($exercice['titre']) ?>" required>
        </div>

        <div class="form-group">
            <label>Auteur</label>
            <input type="text" name="auteur" value="<?= htmlspecialchars($exercice['auteur']) ?>" required>
        </div>

        <div class="form-group">
            <label>Date de création</label>
            <input type="date" name="date_pub" value="<?= $exercice['date_creation'] ?>" required>
        </div>

        <button type="submit" name="modifier">Enregistrer les modifications</button>
        <a href="ajouter.php" class="back-link">Annuler et retourner</a>
    </form>
</div>

</body>
</html>