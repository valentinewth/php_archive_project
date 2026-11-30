<?php
require 'config.php';
require 'functions.php';

checkAuth();

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM requests WHERE id = ?");
$stmt->execute([$id]);
$req = $stmt->fetch();

if (!$req || (!isAdmin() && $req['user_id'] != $_SESSION['user_id'])) {
    die('Ошибка: Заявка не найдена или у вас нет прав!');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fund = trim($_POST['fund']);
    $inventory = trim($_POST['inventory']);
    $case_number = trim($_POST['case_number']);
    
    if (isAdmin()) {
        $status_id = $_POST['status_id'];
        $stmt = $pdo->prepare("UPDATE requests SET fund=?, inventory=?, case_number=?, status_id=? WHERE id=?");
        $stmt->execute([$fund, $inventory, $case_number, $status_id, $id]);

        if ($status_id == 2 || $status_id == 3) {
            $action_text = ($status_id == 2) ? 'выдано' : 'возвращено';
            $stmt_hist = $pdo->prepare("INSERT INTO issuance_history (request_id, admin_id, reader_id, action) VALUES (?, ?, ?, ?)");
            $stmt_hist->execute([$id, $_SESSION['user_id'], $req['user_id'], $action_text]);
        }

    } else {
        $stmt = $pdo->prepare("UPDATE requests SET fund=?, inventory=?, case_number=? WHERE id=?");
        $stmt->execute([$fund, $inventory, $case_number, $id]);
    }

    header('Location: index.php');
    exit;
}

$statuses = $pdo->query("SELECT * FROM statuses")->fetchAll();
?>

<html>
<head>
    <link rel="stylesheet" href="editstyle.css">
</head>
<body>
    <div class="box">
        <h2>Редактирование заявки <?= $id ?></h2>
        
        <form method="POST">
            <label>Номер фонда</label>
            <input type="text" name="fund" value="<?= e($req['fund']) ?>" required>
            
            <label>Номер описи</label>
            <input type="text" name="inventory" value="<?= e($req['inventory']) ?>" required>
            
            <label>Номер дела</label>
            <input type="text" name="case_number" value="<?= e($req['case_number']) ?>" required>

            <?php if (isAdmin()): ?>
                <label>Статус</label>
                <select name="status_id">
                    <?php foreach ($statuses as $status): ?>
                        <option value="<?= $status['id'] ?>" <?= $status['id'] == $req['status_id'] ? 'selected' : '' ?>>
                            <?= e($status['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>
            
            <button type="submit">Сохранить изменения</button>
        </form>
        
        <p>
            <a href="index.php" id="cancelButton">отмена</a>
        </p>
    </div>
</body>
</html>