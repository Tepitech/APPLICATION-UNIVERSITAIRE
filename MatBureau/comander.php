<?php
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();

include_once "con_dbb.php";

if(isset($_POST['commander'])){
    $confirmation_message = ''; // Variable pour stocker le message de confirmation ou d'erreur

    // Récupérer les informations du dernier utilisateur enregistré
    $last_user_query = mysqli_query($con, "SELECT * FROM user ORDER BY id DESC LIMIT 1");
    $last_user = mysqli_fetch_assoc($last_user_query);

    // Vérifier si l'utilisateur existe et a une adresse e-mail valide
    if($last_user && filter_var($last_user['mail'], FILTER_VALIDATE_EMAIL)) {
        $client_email = $last_user['mail']; // Récupérer l'e-mail du dernier utilisateur depuis la base de données
        $tel = $last_user['tel'];
        $id = $last_user['id'];

        // Récupérer les détails des produits du panier
        $products_details = '';
        $total_price = 0;
        foreach($_SESSION['panier'] as $id_produit => $quantite){
            $product_details_query = mysqli_query($con, "SELECT name, price FROM products WHERE id = $id_produit");
            $product_details = mysqli_fetch_assoc($product_details_query);
            $product_name = $product_details['name'];
            $product_price = $product_details['price'];
            $total_price += $product_price * $quantite;
            $products_details .= "$product_name ({$product_price}F CFA, quantité : $quantite), ";
        }
        $products_details = rtrim($products_details, ", "); // Supprimer la dernière virgule et l'espace

        // Envoyer l'e-mail de confirmation
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'tepitechbuild@gmail.com'; // Mettez votre adresse Gmail
            $mail->Password = 'gywd lhju fqxg qphf'; // Mettez votre mot de passe Gmail
            $mail->SMTPSecure = 'tls'; // Utilisez TLS
            $mail->Port = 587; // Port TLS
            $mail->setFrom('tepitechbuild@gmail.com');
            $mail->addAddress($client_email); // Utiliser l'e-mail du dernier utilisateur
            $mail->isHTML(true);
            $mail->Subject = 'Confirmation de commande'; // Correction de la variable 'subject'
            $mail->Body = "Bonjour {$last_user['nom']},<br><br>Voici les détails de votre commande :<br><br>$products_details<br>Total : $total_price F CFA<br><br>Merci de confirmer votre commande en répondant à cet email."; // Ajouter les détails des produits et le total au corps de l'e-mail
            $mail->send();

            // Insérer les détails de la commande dans la table Commander
            $insert_command_query = mysqli_query($con, "INSERT INTO Commander (detail,tel,id_client) VALUES ('$products_details','$tel','$id')");

            if($insert_command_query) {
                $confirmation_message = "Un email de confirmation a été envoyé à $client_email.";
            } else {
                $confirmation_message = "Erreur: Impossible d'insérer les détails de la commande dans la base de données.";
            }
        } catch (Exception $e) {
            $confirmation_message = "Erreur: Impossible d'envoyer l'e-mail de confirmation. Veuillez réessayer plus tard.";
        }

        // Vider le panier
        unset($_SESSION['panier']);
        header("Location: index.php?confirmation_message=" . urlencode($confirmation_message)); // Rediriger avec le message de confirmation
        exit();
    } else {
        // Si l'utilisateur n'existe pas ou n'a pas d'e-mail valide, afficher un message d'erreur
        $confirmation_message = "Erreur: Impossible de récupérer l'adresse e-mail du dernier utilisateur.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commander</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="panier">
    <a href="index.php" class="link">Boutique</a>
    <section>
        <form action="" method="post">
            <table>
                <tr>
                    <th></th>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Action</th>
                </tr>
                <?php 
                $total = 0;
                $ids = array_keys($_SESSION['panier']);
                if(empty($ids)){
                    echo "Votre panier est vide";
                } else {
                    $products = mysqli_query($con, "SELECT * FROM products WHERE id IN (".implode(',', $ids).")");

                    foreach($products as $product):
                        $total += $product['price'] * $_SESSION['panier'][$product['id']];
                ?>
                <tr>
                    <td><img src="images/<?= $product['img'] ?>"></td>
                    <td><?= $product['name'] ?></td>
                    <td><?= $product['price'] ?>F CFA</td>
                    <td><?= $_SESSION['panier'][$product['id']] ?></td>
                    <td><a href="panier.php?del=<?= $product['id'] ?>"><img src="delete.png"></a></td>
                </tr>
                <?php endforeach; ?>

                <tr class="total">
                    <th>Total : <?= $total ?>F CFA</th>
                </tr>
                <tr>
                    <td colspan="5"><button type="submit" name="commander">Commander</button></td>
                </tr>
                <?php } ?>
            </table>
        </form>
    </section>

    <?php if(isset($_GET['confirmation_message'])): ?>
    <div><?= $_GET['confirmation_message'] ?></div>
    <?php endif; ?>
</body>
</html>
