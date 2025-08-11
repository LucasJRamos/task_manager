<?php

    require_once('../database/connection.php');

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $status = filter_input(INPUT_POST, 'status');

    $valid = ['in progress', 'paused', 'completed'];

    if ($id && in_array($status, $valid)) {
        $sql = $pdo->prepare("UPDATE task SET status = :status WHERE id = :id");
        $sql->bindValue(':status', $status);
        $sql->bindValue(':id', $id);
        $sql->execute();

        header('Location: ../Index.php');
        exit;
    }else{
        header('Location: ../Index.php');
        exit;
    }

?>