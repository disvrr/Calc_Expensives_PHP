
<?php
require_once 'functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    $users = read_json_file(USERS_FILE);

    if (strlen($username) < 3) {
        $error = 'Логін повинен містити мінімум 3 символи.';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль повинен містити мінімум 6 символів.';
    } elseif ($password !== $confirm) {
        $error = 'Паролі не співпадають.';
    } else {

        $exists = false;

        foreach ($users as $user) {
            if (strtolower($user['username']) === strtolower($username)) {
                $exists = true;
                break;
            }
        }

        if ($exists) {
            $error = 'Такий користувач вже існує.';
        } else {

            $id = 1;

            foreach ($users as $user) {
                if ($user['id'] >= $id) {
                    $id = $user['id'] + 1;
                }
            }

            $newUser = [
                'id' => $id,
                'username' => $username,
                'password' => $password
            ];

            $users[] = $newUser;

            write_json(USERS_FILE, $users);

            $expenseFile = EXPENSES_DIR . '/user_' . $id . '.json';
            write_json($expenseFile, []);

            $_SESSION['user_id'] = $id;

            header('Location: dashboard.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Реєстрація</title>
</head>
<body>

<h1>Калькулятор витрат</h1>

<h2>Реєстрація</h2>

<form method="POST">

    <label>Логін:</label>
    <input type="text" name="username" required>

    <br><br>

    <label>Пароль:</label>
    <input type="password" name="password" required>

    <br><br>

    <label>Повторіть пароль:</label>
    <input type="password" name="confirm" required>

    <br><br>

    <button type="submit">Зареєструватися</button>

</form>

<p style="color: red;">
    <?php echo htmlspecialchars($error); ?>
</p>

<a href="login.php">Увійти</a>

</body>
</html>
