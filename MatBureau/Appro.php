<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }
    </style>
</head>
<body>
    <h1>Liste des commandes</h1>
    <table>
        <thead>
            <tr>
                <th>Numéro</th>
                <th>Date</th>
                <th>Détails</th>
                <th>Téléphone</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include_once "con_dbb.php";

            // Récupérer les données de la table Commander
            $query = mysqli_query($con, "SELECT * FROM Commander");

            while($row = mysqli_fetch_assoc($query)) {
                echo "<tr>";
                echo "<td>{$row['IdClient']}</td>";
                echo "<td>{$row['Date']}</td>";
                echo "<td>{$row['detail']}</td>";
                echo "<td>{$row['tel']}</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
