<?php

    require_once('../database/connection.php');

    $name = filter_input(INPUT_POST, 'Name');
    $password = filter_input(INPUT_POST, 'Password');
    $confirm = filter_input(INPUT_POST, 'Confirm_Password');

    if ($name && $password && $confirm) {
        if ($password !== $confirm) {
            header('Location: ../Registration.php?error=confirm');
            exit;
        }

        $check = $pdo->prepare("SELECT * FROM users WHERE name = :name");
        $check->bindValue(':name', $name);
        $check->execute();

        if ($check->rowCount() > 0) {
            header('Location: ../Registration.php?error=exists');
            exit;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = $pdo->prepare("INSERT INTO users (name, password) VALUES (:name, :password)");
        $sql->bindValue(':name', $name);
        $sql->bindValue(':password', $hash);
        $sql->execute();

        header('Location: ../Login.php?registered=true');
        exit;
    }
?>
