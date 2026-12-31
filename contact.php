<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body class="bg-light">
        <header>
            <?php
                include("includes/header.php");
            ?>
        </header>  

        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-7 col-md-7 col-lg-4">
                    <h4 class="mb-4">Contact</h4>    
                    <form id="contactForm">
                        <div class="mb-3">
                            <label>Nom</label> 
                            <input type="text" id="name" class="form-control" maxlength="20" placeholder="Entrer votre nom"> 
                        </div>    
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" id="email" class="form-control" maxlength="50" placeholder="Entrer votre email">
                        </div>
                        <div class="mb-3">
                            <label>Sujet</label>
                            <input type="text" id="subject" class="form-control" maxlength="100" placeholder="Entre votre sujet">
                        </div>
                        <div class="mb-3">
                            <label>Message</label>
                            <textarea name="msg" id="msg" class="form-control" rows="6" cols="50" placeholder="Saisissez votre message ici">
                            </textarea>
                        </div>
                        <div class="mb-3">
                            <button type="submit" id="contactBtn" class="btn btn-primary w-100">
                                Envoyer
                            </button>
                        </div>
                    </form>    
                </div>
            </div>
        </div> 
    </body>
</html>