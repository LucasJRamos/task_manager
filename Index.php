<?php

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: Login.php');
    exit;
}

require_once('database/connection.php');

$tasks = [];

$user_id = $_SESSION['user'];

$sql = $pdo->prepare("SELECT * FROM task WHERE users_id = :users_id ORDER BY id ASC");
$sql->bindValue(':users_id', $user_id);
$sql->execute();

if ($sql->rowCount() > 0){
    $tasks = $sql->fetchAll(PDO::FETCH_ASSOC);
}
?><!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="src/styles/style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <title>To-do list</title>
</head>

<body>
    <div id="to_do">
        <h1>Things to do</h1>

        <a href="actions/logout.php" class="form-button" style="margin-top: 10px;">Logout</a>

        <form action="actions/create.php" method="POST" class="to-do-form">
            <input type="text" name="description" placeholder="Write your task here" required>
            <button type="submit" class="form-button">
                <i class="fa-solid fa-plus"></i>
            </button>
        </form>

        <div class="to-do-form">
            <input type="search" placeholder="Search here" id="search">
            <button type="button" class="form-button" id="search-button">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </div>

        <div id="tasks">
            <?php foreach($tasks as $task): ?>
            <div class="task">

                <form action="actions/update-status.php" method="POST" class="status-form">
                    <input type="hidden" name="id" value="<?= $task['id'] ?>">
                    <select name="status" class="status-select" onchange="this.form.submit()">
                        <option value="in progress" <?= $task['status'] === 'in progress' ? 'selected' : '' ?>>In Progress</option>
                        <option value="paused" <?= $task['status'] === 'paused' ? 'selected' : '' ?>>Paused</option>
                        <option value="completed" <?= $task['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                    </select>
                </form>

                <p class="task-description">
                    <?= $task['description'] ?>
                </p>

                <div class="task-actions">
                    <a class="action-button edit-button">
                        <i class="fa-regular fa-pen-to-square"></i>
                    </a>

                    <a href="#" class="action-button delete-button" data-task-id="<?= $task['id'] ?>">
                        <i class="fa-regular fa-trash-can"></i>
                    </a>
                </div>

                <form action="actions/update.php" method="POST" class="to-do-form edit-task hidden">
                    <input type="text" class="hidden" name="id" value="<?= $task['id']?>">
                    <input type="text" name="description" placeholder="Edit your task here" value="<?= $task['description']?>">
                    <button type="submit" class="form-button confirm-button">
                        <i class="fa-solid fa-check"></i>
                    </button>
                </form>
            </div>
            <?php endforeach ?>
        </div>
    </div>

    <div id="delete-modal" class="modal hidden">
        <div class="modal-content">
            <p>Do you want delete this task?</p>
        <div class="modal-buttons">
            <button id="confirm-delete" class="form-button">Yes</button>
            <button id="cancel-delete" class="form-button">Cancel</button>
        </div>
        </div>
    </div>

    <script src="src/javascript/script.js"></script>

</body>

</html>