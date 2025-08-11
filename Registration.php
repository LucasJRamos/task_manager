<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="src/styles/style.css">
    <title>Registration</title>
</head>

<body>
    <div id="to_do">
        <h1>Registration</h1>
        
        <?php if (isset($_GET['error'])): ?>
        <div style="color: pink; text-align: center; margin-bottom: 10px;">
        <?php
            if ($_GET['error'] === 'confirm') {
                echo "The passwords do not match";
            } elseif ($_GET['error'] === 'exists') {
                echo "This username is already in use";
            }
        ?>
        </div>
        <?php endif; ?>

        <form action="actions/register.php" method="POST" class="login-form">
            <div>
                <label style="display: flex; flex-direction: column; align-items: start;">Name</label>
                <input type="text" name="Name" placeholder="Choose your name here" required>
            </div>
            <div>
                <label style="display: flex; flex-direction: column; align-items: start;">Password</label>
                <input type="password" name="Password" placeholder="Choose your password here" required>
            </div>
            <div>
                <label style="display: flex; flex-direction: column; align-items: start;">Confirm Password</label>
                <input type="password" name="Confirm_Password" placeholder="Repeat your password" required>
            </div>
            <div>
                <button type="submit" class="form-button">Register</button>
            </div>
        </form>
    </div>
</body>

</html>