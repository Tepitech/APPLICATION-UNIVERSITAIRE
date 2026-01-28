<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="tab.css">
    <title>Tableu de bord</title>
</head>
<body>
    <h1>Tableau de Bord de FurnitureStore</h1>
    <div class="button">
        <button id="Ap" type="submit">Approvisionnemnet</button>
        <button id="com" type="submit">Commander</button>
    </div>
    <style>
       

    </style>
    <script>
        document.getElementById("Ap").onclick = function () {
    // Redirection vers login.html
    window.location.href = "admin.php";
};
document.getElementById("com").onclick = function () {
    // Redirection vers login.html
    window.location.href = "Appro.php";}
    </script>
</body>
</html>