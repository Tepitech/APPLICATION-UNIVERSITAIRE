<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="login.css">
    <title>Ma page de connexion</title>
</head>

<body>

    <div class="container" id="container">
        <div class="form-container sign-up">
            <form name="toconnect" action="formManager.php" method="POST">
                <h1>Creer Un compte</h1>
                <div class="social-icons">
                    <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
                <span>utilise ton e-mail pour t enregistrer</span>
                <input type="text" placeholder="Name" name="nom">
                <input type="text" placeholder="Firstname" name="Prenom">
                <input type="number" placeholder="telephone" name="tel">
                <input type="email" placeholder="Email" name="email">
                <input type="password" placeholder="Password" name="mot_de_passe">
                <button name="register" type="submit">S' enregistrer</button>
            </form>
        </div>
        <div class="form-container sign-in">
            <form id="connectForm" action="formManager.php" method="post">
                <h1>Se connecter</h1>
                <div class="social-icons">
                    <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
                <span> utilise ton mail et ton mot de passe </span>
                <input type="email" placeholder="Email"   name="email">
                <input type="password" placeholder="Password"   name="mot_de_passe">
                <a href="#">mot de passe oublié</a>
                <button name="connect">Se connecter</button>
            </form>
        </div>
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h2>Bon arrivée parmi nous!!!</h2>
                    <p>Enter vos données de compte</p>
                    <button class="hidden" id="login">Se connecter</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h2>Bon retour parmi nous !!</h2>
                    <p>enregistrer vos données de compte</p>
                    <button class="hidden" id="register">S enregistrer</button>
                </div>
            </div>
        </div>
    </div>

    <script src="login.js"></script>
</body>

</html>