<?php

    session_start();
    require_once('../database/connection.php');

    $name = filter_input(INPUT_POST, 'Name');
    $password = filter_input(INPUT_POST, 'Password');

    if ($name && $password) {
        $sql = $pdo->prepare("SELECT * FROM users WHERE name = :name");
        $sql->bindValue(':name', $name);
        $sql->execute();

    if ($sql->rowCount() === 1) {
        $user = $sql->fetch(PDO::FETCH_ASSOC);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['id'];
            header('Location: ../Index.php');
            exit;
        }
    }
    
    header('Location: ../Login.php?error=invalid');
    exit;
}


?>