<?php

    session_start();
    require_once('../database/connection.php');

    $description = filter_input(INPUT_POST, 'description');
    $user_id = $_SESSION['user'];

    if($description){
        $sql = $pdo->prepare("INSERT INTO task (description, status, users_id) values (:description, 'In progress', :users_id)");
        $sql->bindValue(":description", $description);
        $sql->bindValue(":users_id", $user_id);
        $sql->execute();

        header('Location: ../index.php');
        exit;
    }else{
        header('Location: ../index.php');
        exit;
    }

?>