<?php
require 'config.php';
require 'functions.php';

checkAuth();

if (!isAdmin()) {
    die('Ошибка: Доступ к журналу разрешен только администратору.');
}

$stmt = $pdo->query("
    SELECT h.*, 
           u_admin.login as admin_name, 
           u_reader.login as reader_name,
           r.fund, r.inventory, r.case_number
    FROM issuance_history h
    JOIN users u_admin ON h.admin_id = u_admin.id
    JOIN users u_reader ON h.reader_id = u_reader.id
    JOIN requests r ON h.request_id = r.id
    ORDER BY h.action_date DESC
");
$history = $stmt->fetchAll();
?>

<html>
<head>
    <link rel="stylesheet" href="historystyle.css">
</head>
<body>
    <div class="header"> 
        <span>вы: <b><?= e($_SESSION['login']) ?></b> (<?= isAdmin() ? 'admin' : 'user' ?>)</span>
        <a href="logout.php" class="btn-logout">Выйти</a>
    </div>

    <div class="container">
        <h2>ИСТОРИЯ ВЫДАЧИ И ВОЗВРАТА</h2>
        
        <div class="center-btn">
            <a href="index.php" class="btn">Назад к заявкам</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Дата и время</th>
                    <th>Дело</th>
                    <th>Сотрудник</th>
                    <th>Пользователь</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($history)): ?>
                    <tr><td colspan="5" style="text-align:center;">Журнал пока пуст</td></tr>
                <?php else: ?>
                    <?php foreach ($history as $row): ?>
                        <tr>
                            <td><?= date('d.m.Y H:i', strtotime($row['action_date'])) ?></td>
                            <td>Фонд: <?= e($row['fund']) ?> /Опись: <?= e($row['inventory']) ?> /Дело: <?= e($row['case_number']) ?></td>
                            <td><?= e($row['admin_name']) ?></td>
                            <td><?= e($row['reader_name']) ?></td>
                            <td><?= e($row['action']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>