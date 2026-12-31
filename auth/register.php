<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Register</title>
    </head>
    <body class="bg-light">

        <header>
            <?php
                include("../includes/header.php");
            ?>    
        </header>

        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-10 col-sm-7 col-md-6 col-lg-4">
                    <h4 class="mb-4">Inscription</h4>
                    <div id="message" class="mb-3"></div>
                    <form id="registerForm" action="" method="post">
                        <div class="mb-3">
                            <label>Nom</label>
                            <input type="text" id="lname" class="form-control" maxlength="25" placeholder="Entrer votre nom">
                        </div>
                        <div class="mb-3">
                            <label>Prénom</label>
                            <input type="text" id="fname" class="form-control" maxlength="25" placeholder="Entrer votre prénom"> 
                        </div>
                        <div class="mb-3">
                            <label>Matricule</label>
                            <input type="text" id="matricule" class="form-control" maxlength="20" placeholder="Entrer votre matricule">
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" id="email" class="form-control" maxlength="50" placeholder="Entrer votre email">
                        </div>
                        <div class="mb-3">
                            <label>Mot de passe</label>
                            <input type="password" id="pwd" class="form-control" minlength="8" placeholder="8 caractères minimum">
                        </div>
                        <div class="mb-3">
                            <label>Confirmez votre mot de passe</label>
                            <input type="password" class="form-control" minlength="8" placeholder="Encore une fois">
                        </div>
                        <div class="mb-3">
                        <button type="submit" id="signupBtn" class="btn btn-primary w-100">S'inscrire</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <script src="assets/js/jquery-4.1.0.min.js"></script>
        <script src="ajax/validate.email.matricule.js"></script>     
    </body>
</html>