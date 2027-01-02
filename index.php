<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Getion de la bibliothèque universiatire</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
</head>    
<body>
    <header>
        <?php
            include("includes/header.php");
        ?>    
    </header>
    <?php
        require("includes/db.php"); 
    ?>
    <section class="bg-dark text-light p-5 text-center">
        <div class="container">
            <div class="d-flex-lg align-items-center">
                <div class="container">
                    <h3>
                        Désormais, vous pouvez emprunter nos livres après réservation sur notre site, <span class="text-info">le déplaçement ne sera uniquement que pour récupérer le votre.</span><br/>
                        <p class="d-block">
                            Nous sommes disponible tous les jours de 08h00<br>
                            à midi et de 01h00 à 05h00 l'aprés midi, sauf 
                            le vendredi et le samedi.
                        </p>
                    </h3>    
                </div>
                <!--
                <div class="container">
                    <img class="img-fluid d-none d-md-block mx-auto" src="assets/img/open-book.jpg" alt="">
                </div> !-->
            </div>
        </div>
    </section>

    <section class="bg-warning text-light mt-0 p-3">
        <div class="container">
            <div class="input-group input-group-dm mb-0">
                <span class="input-group-text">Chercher (Titre , auteur ou ISBN)
                    <input id ="search" type="text" class="form-control">
                </span>
            </div>    
        </div>
    </section> 

    <section class="p-5">
        <div class="container">
            <h3 id="found">Nous avons ajouté:</h3><br/>
            <div id="books" class="row text-center">
                <!-- HTML WILL BE ADDED HERE BY VANILLA JAVASCRIPTS AND JQUERY !--> 
            </div>
        </div>
    </section>

    <script src="assets/js/jquery-4.1.0.min.js"></script>
    <script src="ajax/search.js"></script>     
    
    <footer class="footer mt-auto py-3">
        <div class="container">
            <?php
                include("includes/footer.php");
            ?>
        </div>
    </footer>
</body>
</html>
