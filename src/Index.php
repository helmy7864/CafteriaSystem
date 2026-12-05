<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="./Inventory/test.css">
    <style>
        #index{
            margin-top: 110px;
        }
    </style>
</head>

<body id="index">
    <?php if (($_GET['error'] ?? '') === 'NoUser'): ?>
        <p class="error">Wrong email or password.</p>
    <?php elseif (($_GET['error'] ?? '') === 'login'): ?>
        <p class="error">Please log in first.</p>
    <?php endif; ?>
    <form action="PHPF/login.php" method="POST">
        <div>
            <label for="e_mail">Email</label>
            <input type="email" name="e_mail" id="e_mail" required>
        </div>

        <div>
            <label for="pass">Password</label>
            <input type="password" name="pass" id="pass" required>
        </div>

        <div>
            <button type="submit">Login</button>
        </div>
    </form>
</body>

</html>