<?php

    $host = 'localhost';
    $dbname = 'taskmanager';
    $user = 'root';
    $pass = 'Mega1045895!';

    try{

        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    
    }catch(PDOExeption $e){

        echo "Error: " . $e->getMessage();
    }
?>