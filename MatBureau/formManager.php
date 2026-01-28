<?php
   include "connction.php";
// Traitement du formulaire d'inscription
if (isset($_POST['register'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['Prenom'];  
    $email = $_POST['email']; 
    $mot_de_passe = $_POST['mot_de_passe'];
    $tel = $_POST['tel'];
    $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    // Insertion des données dans la base de données
    $sql = "INSERT INTO user (password, nom, mail, prenom,tel) VALUES ('$mot_de_passe_hash','$nom','$email','$prenom','$tel')";

    if ($conn->query($sql) === TRUE) {
        header("Location: bout.php");
    } else {
        echo "Erreur : " . $sql . "<br>" . $conn->error;
    }
}

// Traitement du formulaire de connexion
if (isset($_POST['connect'])) {
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];

    // Récupération du mot de passe hashé de la base de données
    $sql = "SELECT password FROM user WHERE mail='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $mot_de_passe_hash = $row['password'];

        // Vérification du mot de passe
        if (password_verify($mot_de_passe, $mot_de_passe_hash)) {
            header("Location: bout.php");
            exit;
        } else {
            echo "Email ou mot de passe incorrect.";
        }
    } else {
        echo "Email ou mot de passe incorrect.";
    }
}

// Fermer la connexion
$conn->close();
?>
