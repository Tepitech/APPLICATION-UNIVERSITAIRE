<?php 
session_start();
include_once "con_dbb.php";

if(isset($_GET['del'])){
    $id_del = $_GET['del'];
    unset($_SESSION['panier'][$id_del]);
}

if(isset($_POST['commander'])){
    // Vérifier s'il y a des articles dans le panier
    if(empty($_SESSION['panier'])){
        echo "Votre panier est vide";
    } else {
        $ids = array_keys($_SESSION['panier']);
        $productDetails = "";
        $total = 0;

        // Récupérer les détails des produits depuis la base de données
        $products = mysqli_query($con, "SELECT id, name, price FROM products WHERE id IN (" . implode(',', $ids) . ")");
        if(!$products){
            echo "Erreur lors de la récupération des produits : " . mysqli_error($con);
        } else {
            foreach ($products as $product) {
                // Calculer le prix total
                $total += $product['price'] * $_SESSION['panier'][$product['id']];
                // Construire la chaîne de détails du produit
                $productDetails .= $product['name'] . " (" . $product['price'] . "F CFA, quantité : " . $_SESSION['panier'][$product['id']] . "), ";
            }
            $productDetails = rtrim($productDetails, ", ") . ".";

            // Insérer dans la table "commander"
            $insert = "INSERT INTO commander (detail) VALUES ('" . mysqli_real_escape_string($con, $productDetails) . "')";
            $upload = mysqli_query($con, $insert); 
            if (!$upload) { 
                echo "Erreur lors de l'insertion des détails de commande : " . mysqli_error($con); 
            } else { 
                header("Location: comander.php"); 
                exit(); 
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="panier">
    <a href="index.php" class="link">Boutique</a>
    <section>
        <form action="comander.php" method="post"> <!-- Formulaire pour envoyer les données à commander.php -->
            <table>
                <tr>
                    <th></th>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Action</th>
                </tr>
                <?php 
                $total = 0 ;
                $ids = array_keys($_SESSION['panier']);
                if(empty($ids)){
                    echo "Votre panier est vide";
                } else {
                    $products = mysqli_query($con, "SELECT * FROM products WHERE id IN (".implode(',', $ids).")");

                    foreach($products as $product):
                        $total = $total + $product['price'] * $_SESSION['panier'][$product['id']];
                ?>
                <tr>
                    <td><img src="images/<?=$product['img']?>"></td>
                    <td><?=$product['name']?></td>
                    <td><?=$product['price']?>F CFA</td>
                    <td><?=$_SESSION['panier'][$product['id']]?></td>
                    <td><a href="panier.php?del=<?=$product['id']?>"><img src="delete.png"></a></td>
                </tr>
                <?php endforeach; ?>

                <tr class="total">
                    <th>Total : <?=$total?>F CFA</th>
                </tr>
                <tr>
                    <td colspan="5"><button type="submit" name="commander">Commander</button></td>
                </tr>
                <?php } ?>
            </table>
        </form>
    </section>
</body>
</html>
