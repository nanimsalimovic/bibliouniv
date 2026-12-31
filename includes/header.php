<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href='/'>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <title>navigation Menu</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
        <div class="container">
            <a href="#" class="navbar-brand">BiblioUniv</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navmenu" >
                <ul class="navbar-nav ms-auto" >
                    <li class="nav-item">
                        <a href="auth/login.php" class="nav-link">Connexion</a>
                    </li>
                    <li class="nav-item">
                        <a href="#catalogue" class="nav-link">Catalogue</a>
                    </li>    
                    <li class="nav-item">
                        <a href="contact.php" class="nav-link">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <script src="assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>