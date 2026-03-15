<?php
require_once("connectBD.php");

if(isset($_POST['btn'])){
    $titre = $_POST['titre'];
    $auteur = $_POST['auteur'];
    $date_pub = $_POST['date_pub'];

    $insert = $data->prepare("INSERT INTO exercice (titre,auteur,date_creation) VALUES (?,?,?)");
    $insert->execute([$titre,$auteur,$date_pub]);

    echo "<p style='text-align:center; color:green;'>L'exercie a été ajouté avec succes</p>";
}


$requete = $data->query("SELECT * FROM exercice");
$exercices = $requete->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Exercices</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            margin-top: 20px;
            color: #007BFF;
        }

        
        form {
            max-width: 400px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        form div {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        input {
            width: 100%;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        
        table {
            width: 90%;
            margin: 30px auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        table caption {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #007BFF;
        }

        thead {
            background-color: #007BFF;
            color: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tbody tr:hover {
            background-color: #e0e0e0;
        }

        /* Boutons Modifier / Supprimer */
        .action-btn {
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 4px;
            color: white;
            margin: 0 3px;
            font-weight: bold;
        }

        .modifier-btn {
            background-color: green;
        }

        .modifier-btn:hover {
            background-color: darkgreen;
        }

        .supprimer-btn {
            background-color: red;
        }

        .supprimer-btn:hover {
            background-color: darkred;
        }

        /* Responsive */
        @media (max-width: 600px) {
            table, form {
                width: 95%;
            }

            th, td {
                font-size: 14px;
                padding: 6px;
            }

            button {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<h1>Gestion des Exercices</h1>

<form method="POST">
    <legend>Ajouter un exercice</legend>

    <div>
        <label for="titre">Titre :</label>
        <input type="text" id="titre" name="titre" required placeholder="Ex: Les Misérables">
    </div>

    <div>
        <label for="auteur">Auteur :</label>
        <input type="text" id="auteur" name="auteur" required placeholder="Ex: Victor Hugo">
    </div>

    <div>
        <label for="date_pub">Date de création :</label>
        <input type="date" id="date_pub" name="date_pub" required>
    </div>

    <button type="submit" name="btn">Ajouter</button>
</form>

<table>
    <caption>Liste des exercices</caption>
    <thead>
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Auteur</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($exercices as $user): ?>
        <tr>
            <td><?php echo $user['id']; ?></td>
            <td><?php echo htmlspecialchars($user['titre']); ?></td>
            <td><?php echo htmlspecialchars($user['auteur']); ?></td>
            <td><?php echo htmlspecialchars($user['date_creation']); ?></td>
            <td>
                <a href="modifier.php?id=<?php echo $user['id']; ?>" class="action-btn modifier-btn">Modifier</a>
                <a href="supprimer.php?id=<?php echo $user['id']; ?>" 
                   onclick="return confirm('Voulez-vous vraiment supprimer cet exercice ?');"
                   class="action-btn supprimer-btn">
                   Supprimer
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>