
<?php
require_once 'functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $users = read_json_file(USERS_FILE);

    foreach ($users as $user) {

        if (
            $user['username'] === $username &&
            $user['password'] === $password
        ) {
            $_SESSION['user_id'] = $user['id'];

            header('Location: dashboard.php');
            exit;
        }
    }

    $error = 'Неправильний логін або пароль!';
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вхід</title>
</head>
<body>

<h1>Калькулятор витрат</h1>

<h2>Вхід</h2>

<form method="POST">

    <label>Логін:</label>
    <input type="text" name="username" required>

    <br><br>

    <label>Пароль:</label>
    <input type="password" name="password" required>

    <br><br>

    <button type="submit">Увійти</button>

</form>

<p style="color: red;">
    <?php echo htmlspecialchars($error); ?>
</p>

<a href="register.php">Зареєструватися</a>

</body>
</html>
