<?php
require 'config.php';
require 'functions.php';

checkAuth();

if (isAdmin()) {
    $stmt = $pdo->query("SELECT r.*, u.login, s.name as status_name 
                         FROM requests r 
                         JOIN users u ON r.user_id = u.id 
                         JOIN statuses s ON r.status_id = s.id 
                         ORDER BY r.created_at DESC");
} else {
    $stmt = $pdo->prepare("SELECT r.*, s.name as status_name 
                           FROM requests r 
                           JOIN statuses s ON r.status_id = s.id 
                           WHERE r.user_id = ? 
                           ORDER BY r.created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
}
$requests = $stmt->fetchAll();
?>

<html>
<head>
    <link rel="stylesheet" href="indexstyle.css">
</head>
<body>
    <div class="header">
        <span>вы: <b><?= e($_SESSION['login']) ?></b> (<?= isAdmin() ? 'admin' : 'user' ?>)</span>
        <a href="logout.php" class="btn-logout">Выйти</a>
    </div>

    <div class="container">
        <h2>СПИСОК ЗАЯВОК НА ВЫДАЧУ ДЕЛ</h2>
        
        <div class="action-buttons">
            <a href="create.php" class="btn btn-add">Создать заявку</a>
            
            <?php if (isAdmin()): ?>
                <a href="history.php" class="btn">Журнал выдачи</a>
            <?php endif; ?>
        </div>

        <table>
            <thead>
                <tr>
                    <th>№</th>
                    <?php if (isAdmin()): ?><th>Автор</th><?php endif; ?>
                    <th>Фонд</th>
                    <th>Опись</th>
                    <th>Дело</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($requests)): ?>
                    <tr><td colspan="<?= isAdmin() ? '8' : '7' ?>" style="text-align:center;">Заявок пока нет</td></tr>
                <?php else: ?>
                    <?php foreach ($requests as $req): ?>
                        <tr>
                            <td><?= $req['id'] ?></td>
                            <?php if (isAdmin()): ?><td><?= e($req['login']) ?></td><?php endif; ?>
                            <td><?= e($req['fund']) ?></td>
                            <td><?= e($req['inventory']) ?></td>
                            <td><?= e($req['case_number']) ?></td>
                            <td><?= e($req['status_name']) ?></td>
                            <td><?= date('d.m.Y', strtotime($req['created_at'])) ?></td>
                            <td>
                                <a href="update.php?id=<?= $req['id'] ?>" class="btn btn-edit">Ред.</a>
                                <a href="delete.php?id=<?= $req['id'] ?>" class="btn btn-del" onclick="return confirm('удалить заявку?');">Удалить</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>