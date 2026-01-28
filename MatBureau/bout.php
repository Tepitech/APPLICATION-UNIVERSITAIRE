<?php 
session_start();

// Vérifier si la variable de session 'panier' est définie
$panierCount = isset($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Afficher le nombre de produits dans le panier -->
    <a href="panier.php" class="link">Panier<span><?= $panierCount ?></span></a>
    <section class="products_list">
        <?php 
        // Inclure la page de connexion
        include_once "con_dbb.php";
        // Afficher la liste des produits
        $req = mysqli_query($con, "SELECT * FROM products");
        while ($row = mysqli_fetch_assoc($req)) { 
        ?>
        <form action="" class="product">
            <div class="image_product">
                <img src="images/<?= $row['img'] ?>">
            </div>
            <div class="content">
                <h4 class="name"><?= $row['name'] ?></h4>
                <h2 class="price"><?= $row['price'] ?>XOF</h2>
                <a href="ajouter_panier.php?id=<?= $row['id'] ?>" class="id_product">Ajouter au panier</a>
            </div>
        </form>
        <?php } ?>
    </section>
</body>
</html>
