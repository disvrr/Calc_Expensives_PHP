
<?php
require_once 'functions.php';

require_login();

$user = current_user();

$expenseFile = EXPENSES_DIR . '/user_' . $user['id'] . '.json';

$expenses = read_json_file($expenseFile);

$total = 0;

foreach ($expenses as $expense) {
    $total += $expense['price'];
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Мої витрати</title>
</head>
<body>

<h1>Калькулятор витрат</h1>

<p>
    Вітаємо,
    <?php echo htmlspecialchars($user['username']); ?>!
</p>

<a href="logout.php">Вийти</a>

<hr>

<h2>Мої витрати</h2>

<p>
    Загальна сума:
    <?php echo number_format($total, 2); ?> грн
</p>

<p>
    Кількість витрат: <?php echo count($expenses); ?>
</p>

<hr>

<h2>Додати витрату</h2>

<form method="POST" action="add_expense.php">

    <label>Назва витрати:</label>
    <input type="text" name="name" required>

    <br><br>

    <label>Сума (грн):</label>
    <input type="number" name="price" min="0.01" step="0.01" required>

    <br><br>

    <button type="submit">Додати</button>

</form>

<hr>

<h2>Історія витрат</h2>

<?php if (empty($expenses)): ?>

    <p>Витрат поки немає.</p>

<?php else: ?>

    <table border="1" cellpadding="8">

        <tr>
            <th>Назва</th>
            <th>Сума</th>
            <th>Дата</th>
        </tr>

        <?php foreach (array_reverse($expenses) as $expense): ?>

            <tr>
                <td>
                    <?php echo htmlspecialchars($expense['name']); ?>
                </td>

                <td>
                    <?php echo number_format($expense['price'], 2); ?> грн
                </td>

                <td>
                    <?php echo htmlspecialchars($expense['date']); ?>
                </td>
            </tr>

        <?php endforeach; ?>

    </table>

<?php endif; ?>

</body>
</html>
