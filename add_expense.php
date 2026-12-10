
<?php
require_once 'functions.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user = current_user();

    $name = trim($_POST['name'] ?? '');
    $price = $_POST['price'] ?? '';

    if ($name === '' || !is_numeric($price) || $price <= 0) {
        die('Помилка: введіть правильну назву та суму.');
    }

    $expenseFile = EXPENSES_DIR . '/user_' . $user['id'] . '.json';

    $expenses = read_json_file($expenseFile);

    $newExpense = [
        'name' => $name,
        'price' => (float) $price,
        'date' => date('d.m.Y H:i')
    ];

    $expenses[] = $newExpense;

    write_json($expenseFile, $expenses);

    header('Location: dashboard.php');
    exit;

} else {
    header('Location: dashboard.php');
    exit;
}
