<?php   

    $dbUser = "salim";
    $dbPass = "S@lim";
    $host="localhost" ;
    $dbName = "bibliouniv";
    $dsn = "mysql:host={$host};dbname={$dbName}";

    try{
        $pdo = new PDO($dsn, $dbUser, $dbPass);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
    }catch(PDOexception $e){
        die("Connection failed: ".$e->getMessage());
    }
?>