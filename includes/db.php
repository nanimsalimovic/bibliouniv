<?php 
    require_once("config.php");
    
    function matriculeExists(String $matricule, PDO $pdo):bool{
        header('Content-Type: application/json');
        $sqlQuery = 
                "SELECT matricule FROM utilisateur ".
                "WHERE matricule = :matricule";
        $stmt = $pdo->prepare($sqlQuery);
        $stmt->execute(['matricule' => $matricule]);
        if ($stmt->fetch()) 
            return true;
        else return false;
    }

    function emailExists(String $email, PDO $pdo):bool{
        header('Content-Type: application/json');
        $sqlQuery =
                "SELECT email FROM utilisateur ".
                "WHERE email = :email";
        $stmt = $pdo->prepare($sqlQuery);
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) 
            return true;
        else return false;
    }

    function getLastAddedBooks(PDO $pdo):array{
        header('Content-Type: application/json');
        $sqlQuery = 
                "SELECT couverture, titre, auteur, nom, nb_disponibles " .
                "FROM (livre JOIN categorie ON categorie.id = livre.categorie_id) " .
                "ORDER BY date_ajout DESC ".
                "LIMIT 6";
        $stmt = $pdo->query($sqlQuery);        
        $books = $stmt->fetchAll();
        return $books;
    }

    function searchForBooks(PDO $pdo):array{
        header('Content-Type: application/json');
        $key = $_GET["key"]."%";

        $sqlQuery =
                "SELECT couverture, titre, auteur, nom, nb_disponibles " .
                "FROM (livre JOIN categorie ON categorie.id = livre.categorie_id) " .
                "WHERE isbn LIKE :key OR auteur LIKE :key OR titre LIKE :key ".
                "ORDER BY titre";
        $stmt = $pdo->prepare($sqlQuery);
        $stmt->execute(['key'=> $key]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    if (isset($_GET['action'])){
        $action = $_GET['action'];
        switch ($action) {
            case 'searchForBooks':
                $data = searchForBooks($pdo);
                echo json_encode(['status' => 'success', 'data'=> $data]);
                break;
            case 'getLastAddedBooks':    
                $data = getLastAddedBooks($pdo);
                echo json_encode(['status' => 'success', 'data' => $data]);
                break;       
            case 'emailExists':
                $data = emailExists($_GET['email'], $pdo);
                echo json_encode(['status' => 'success', 'data' => $data]);
                break;    
            case 'matriculeExists':
                $data = matriculeExists($_GET['matricule'], $pdo);
                echo json_encode(['status' => 'success', 'data' => $data]);    
                break;
        }
    }
?>