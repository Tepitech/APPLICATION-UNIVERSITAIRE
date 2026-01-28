<?php
include 'connction.php';

$message = array(); // Initialise le tableau de messages

// Ajout de produit
if(isset($_POST['add_product'])){
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_price = $_POST['product_price'];
    $product_qte = $_POST['product_quantite'];
    $product_image = $_FILES['product_image']['name'];
    $product_image_tmp_name = $_FILES['product_image']['tmp_name'];
    $product_image_folder = 'images/'.$product_image;
    
    if(empty($product_name) || empty($product_price) || empty($product_qte) || empty($product_image)){
        $message[] = 'Veuillez remplir tous les champs';
    } else {
       $insert = "INSERT INTO products (img, price, name, Qte) VALUES ('$product_image', '$product_price', '$product_name', '$product_qte')";
       $upload = mysqli_query($conn, $insert);
       if($upload){
            move_uploaded_file($product_image_tmp_name, $product_image_folder);
            $message[] = 'Vous avez ajouté '.$product_qte.' unité(s) de '.$product_name;
       } else {
            $message[] = 'Produit non ajouté';
       }
    }   
}

// Suppression de produit
elseif(isset($_POST['delete_product'])) {
    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $delete_query = "DELETE FROM products WHERE id = '$product_id'";
    $delete_result = mysqli_query($conn, $delete_query);
    if($delete_result) {
        $message[] = "Le produit a été supprimé avec succès.";
    } else {
        $message[] = "Erreur lors de la suppression du produit.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrateur</title>
    <link rel="stylesheet" href="stylle.css"> <!-- Supposant que vous avez un fichier nommé style.css pour le style -->
    <style>
        /* Votre CSS ici */
        .btn-reset{
            background-color: green;
            color: white;
            border: none;
            width: 80%;
            height: 6vh;
            margin-left:4px;
            margin-bottom:3px;
            border-radius: .5rem;

        }.btn-clean{
            background-color: red;
            color: white;
            border: none;
            width: 80%;
            height: 6vh;
            margin-left:4px;
            border-radius: .5rem;

        }
    </style>
</head>
<body>
    <?php
    if(isset($message)){ 
        foreach($message as $msg){
            echo '<span class="message">'.$msg.'</span>';
        }
    }
    ?>

    <div class="container">
        <div class="admin-product-form-container">
            <form action="" method="post" enctype="multipart/form-data">
                <h3>Approvisionnement de Stocks</h3>
                <input type="text" placeholder="Entrer le nom du nouveau produit" name="product_name" class="box">
                <input type="number" placeholder="Entrer le prix du nouveau produit" name="product_price" class="box">
                <input type="number" placeholder="Entrer la nouvelle quantité" name="product_quantite" class="box">
                <input type="file" accept="image/png, image/jpg , image/jpeg"  name="product_image" class="box">
                <input type="submit" class="btn" name="add_product" value="Ajouter produit">
            </form> 
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nom du produit</th>
                        <th>Prix</th>
                        <th>Quantité</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $select = "SELECT * FROM products";
                    $result = mysqli_query($conn, $select);
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>".$row['name']."</td>";
                        echo "<td>".$row['price']."</td>";
                        echo "<td>".$row['Qte']."</td>";
                        echo "<td><img src='images/".$row['img']."' width='150' height='150'></td>";
                        echo "<td>
                                <form action='modify_product.php' method='get'>
                                    <input type='hidden' name='product_id' value='".$row['id']."'>
                                    <input type='submit' value='Modifier' class='btn-reset'>
                                </form>
                                <form method='post'>
                                    <input type='hidden' name='product_id' value='".$row['id']."'>
                                    <input type='submit' name='delete_product' value='Supprimer' class='btn-clean'>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body> 
</html>
