<?php
include 'connction.php';

$message = '';

// Si le formulaire de modification est soumis
if(isset($_POST['update_product'])) {
    // Récupérer les données du formulaire
    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $new_name = mysqli_real_escape_string($conn, $_POST['new_name']);
    $new_price = mysqli_real_escape_string($conn, $_POST['new_price']);
    $new_quantity = mysqli_real_escape_string($conn, $_POST['new_quantity']);
    
    // Exécuter la requête SQL pour mettre à jour le produit
    $update_query = "UPDATE products SET name = '$new_name', price = '$new_price', Qte = '$new_quantity' WHERE id = '$product_id'";
    $update_result = mysqli_query($conn, $update_query);
    
    if($update_result) {
        $message = "Le produit a été mis à jour avec succès.";
    } else {
        $message = "Erreur lors de la mise à jour du produit.";
    }
}

// Récupérer l'ID du produit à modifier à partir de la requête GET
if(isset($_GET['product_id'])) {
    $product_id = mysqli_real_escape_string($conn, $_GET['product_id']);
    $select_query = "SELECT * FROM products WHERE id = '$product_id'";
    $select_result = mysqli_query($conn, $select_query);
    if(mysqli_num_rows($select_result) > 0) {
        $row = mysqli_fetch_assoc($select_result);
    } else {
        // Rediriger vers la page principale si l'ID du produit n'est pas valide
        header("Location: index.php");
        exit;
    }
} else {
    // Rediriger vers la page principale si aucun ID de produit n'est fourni
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Produit</title>
    <link rel="stylesheet" href="stylle.css"> <!-- Supposant que vous avez un fichier nommé style.css pour le style -->
    <style>
        .message {
            color: green;
        }
    </style>
</head>
<body>
    <?php if(!empty($message)) echo "<p class='message'>$message</p>"; ?>

    <div class="container">
        <div class="admin-product-form-container">
            <h3>Modifier Produit</h3>
            <form action="" method="post">
                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                <label for="new_name">Nouveau Nom:</label>
                <input type="text" name="new_name" id="new_name" value="<?php echo $row['name']; ?>" class="box"><br><br>
                <label for="new_price">Nouveau Prix:</label>
                <input type="number" name="new_price" id="new_price" value="<?php echo $row['price']; ?>" class="box"><br><br>
                <label for="new_quantity">Nouvelle Quantité:</label>
                <input type="number" name="new_quantity" id="new_quantity" value="<?php echo $row['Qte']; ?>" class="box"><br><br>
                <input type="submit" name="update_product" value="Mettre à jour" class="btn">
            </form> 
        </div>
    </div>
</body>
</html>
