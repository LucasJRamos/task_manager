<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="src/styles/style.css">
    <title>Login</title>
</head>

<body>
    <div id="to_do">
        <h1>Login</h1>

        <?php if (isset($_GET['error'])): ?>
        <div style="color: pink; text-align: center;">
        <?php
            if ($_GET['error'] === 'invalid') {
                echo "Invalid username or password";
            } elseif ($_GET['error'] === 'empty') {
                echo "Fill all fields.";
            }
        ?>
    </div>
    <?php endif; ?>

    <?php if (isset($_GET['registered']) && $_GET['registered'] === 'true'): ?>
    <div style="color: lightgreen; text-align: center;">
        Registration successful!
    </div>
    <?php endif; ?>

        <form action="actions/login.php" method="POST" class="login-form">
            <div>
                <label style="display: flex; flex-direction: column; align-items: start;">Name</label>
                <input type="text" name="Name" placeholder="Write your name here" required>
            </div>
            <div>
                <label style="display: flex; flex-direction: column; align-items: start;">Password</label>
                <input type="password" name="Password" placeholder="Write your password here" required>
            </div>
            <div>
                <button type="submit" class="form-button">Submit</button>
            </div>
        </form>
        <a href="Registration.php" class="form-button" style="margin-bottom: 10px; text-align: center;">
            Don't have a login?
        </a>
    </div>
</body>

</html>