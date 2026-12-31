<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login page</title>
    </head>
    <body class="bg-light">

        <header>
            <?php
                include("../includes/header.php");
            ?>    
        </header>

        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-10 col-sm-7 col-md-5 col-lg-4">
                    <h4 class="mb-4">Connexion</h4>
                    <div id="message" class="mb-3"></div>
                    <form id="loginForm">
                        <div class="mb-3">
                            <label>Nom</label>
                            <input type="text" id="name" class="form-control" maxlength="25" placeholder="Entrer votre nom">
                        </div>
                        <div class="mb-3">
                            <label>Mot de passe</label>
                            <input type="password" id="pwd" class="form-control" maxlength="25" placeholder="Entrer votre mot de passe">
                        </div>
                        <div class="mb-3">
                            <button type="submit" id="loginBtn" class="btn btn-primary w-100">
                                Connecter
                            </button>
                        </div>
                    </form>
                    <div class="mb-4">
                        <p class="mt-3 text-center">
                        Vous n'êtes pas inscrits?<a href="auth/register.php">S'inscrire</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <script src="assets/js/bootstrap.bundle.min.js"></script>
    </body>
</html>