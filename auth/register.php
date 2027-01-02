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
                    <form id="registerForm" action="<?php $_SERVER['PHP_SELF']?>" method="post">
                        <div class="mb-3">
                            <label>Nom</label>
                            <input type="text" name="lname" class="form-control" maxlength="25" placeholder="Entrer votre nom">
                        </div>
                        <div class="mb-3">
                            <label>Prénom</label>
                            <input type="text" name="fname" class="form-control" maxlength="25" placeholder="Entrer votre prénom"> 
                        </div>
                        <div class="mb-3">
                            <label>Rôle</label>
                            <select name="role" class="form-control">
                                <option value="etudiant">Etudiant</option>
                                <option value="admin">Administrateur</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Matricule</label>
                            <input type="text" name="matricule" class="form-control" maxlength="20" placeholder="Entrer votre matricule">
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" maxlength="50" placeholder="Entrer votre email">
                        </div>
                        <div class="mb-3">
                            <label>Mot de passe</label>
                            <input type="password" name="pwd" id="pwd" class="form-control" maxlength="16" placeholder="8 caractères minimum">
                        </div>
                        <div class="mb-3">
                            <label>Confirmez votre mot de passe</label>
                            <input type="password" name="cpwd" id="cpwd" class="form-control" maxlength="16" placeholder="Encore une fois">
                        </div>
                        <div class="mb-3">
                            <button type="submit" id="signupBtn" name="submitBtn" class="btn btn-primary w-100">Valider</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <script src="assets/js/jquery-4.1.0.min.js"></script>
        <script src="ajax/validate.email.matricule.js"></script>     

        <?php

            require_once('../includes/db.php');

            function showMessage(String $alert, String $msg){
                $divAlert = "$('<div>').addClass('alert alert-$alert').text('$msg')";
                echo "<script> ".
                    "$('#message').empty().append($divAlert);".
                    "setTimeout(() => {
                        $('#message').empty();
                    }, 3000);".
                    "</script>";
                exit;    
            }

            //validate registration form
            $lname = trim($_POST['lname']) ?? '';
            $fname = trim($_POST['fname']) ?? '';
            $mat = trim($_POST['matricule']) ?? '';
            $email = trim($_POST['email']) ?? '';
            $pwd = trim($_POST['pwd']) ?? '';
            $cpwd = trim($_POST['cpwd']) ?? '';

            if (isset($_POST['submitBtn'])){
                //Fields can not be empty
                if ($lname === '' || $fname === '' || $mat === '' || $email = '' || $pwd === '')
                    showMessage('danger', 'Veuillez renseigner tous les champs.!');

                if (strlen($pwd) < 8)
                    showMessage('danger', 'Mot de passe doit être supérieur ou égale à 8 caractères!.') ;

                echo "pwd type is type($pwd), cpwd type is type($cpwd)";
                echo "val: $pwd, val; $cpwd";
                if ($pwd !== $cpwd)
                    showMessage('danger', 'Les mots de passe ne sont pas identiques!.') ;
            }    
        ?>    

    </body>
</html>