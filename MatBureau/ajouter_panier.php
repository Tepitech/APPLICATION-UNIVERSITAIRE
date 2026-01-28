<?php
//inclure la page de connexion
include_once "con_dbb.php";

//verifier si une session existe
session_start();

//creer la session panier si elle n'existe pas
if(!isset($_SESSION['panier'])){
    $_SESSION['panier'] = array();
}

//récupération de l'id dans le lien
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    //vérifier si le produit existe dans la base de données
    $produit = mysqli_query($con, "SELECT * FROM products WHERE id = $id");
    if(mysqli_num_rows($produit) == 0) {
        //si le produit n'existe pas
        die("Ce produit n'existe pas");
    }

    //ajouter le produit dans le panier
    if(isset($_SESSION['panier'][$id])){
        $_SESSION['panier'][$id]++;
    } else {
        $_SESSION['panier'][$id] = 1;
    }

    //redirection vers la page index.php
    header("Location: bout.php");
    exit; // assurez-vous qu'aucune autre sortie n'est générée après cette redirection
}
?>
