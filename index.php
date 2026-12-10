<?php
require __DIR__ . '/lib.php';

page_header('Калькулятор витрат', $user);
if ($error) echo '<p class="err">' . e($error) . '</p>';

?>


<form method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input name="name" placeholder="Назва позиції" maxlength="100" required>
    <input name="amount" placeholder="Вартість, напр. 149.90" inputmode="decimal" required>
    <button>Додати витрату</button>
</form>
 
<?php if (!$expenses): ?>
    <p>Витрат поки немає.</p>
<?php else: ?>
    <table>
        <tr><th>Дата</th><th>Позиція</th><th class="num">Вартість</th></tr>
        <?php foreach (array_reverse($expenses) as $x): ?>
            <tr>
                <td><?= e($x['date']) ?></td>
                <td><?= e($x['name']) ?></td>
                <td class="num"><?= number_format($x['amount'], 2, '.', ' ') ?></td>
            </tr>
        <?php endforeach; ?>
        <tr><th colspan="2">Разом</th><th class="num"><?= number_format($total, 2, '.', ' ') ?></th></tr>
    </table>
<?php endif; ?>
<?php page_footer();
 