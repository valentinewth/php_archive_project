<?php
require 'config.php';
require 'functions.php';

checkAuth();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fund = trim($_POST['fund'] ?? '');
    $inventory = trim($_POST['inventory'] ?? '');
    $case_number = trim($_POST['case_number'] ?? '');

    if (empty($fund) || empty($inventory) || empty($case_number)) {
        $error = 'Заполните все поля';
    } else {
        $stmt = $pdo->prepare("INSERT INTO requests (user_id, fund, inventory, case_number) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $fund, $inventory, $case_number]);
        
        header('Location: index.php');
        exit;
    }
}
?>

<html>
<head>
    <link rel="stylesheet" href="createstyle.css">
</head>
<body>
    <div class="card">
        <h2>Новая заявка</h2>
        <?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>
        
        <form method="POST">
            <label>Номер фонда</label>
            <input type="text" name="fund" required>
            
            <label>Номер описи</label>
            <input type="text" name="inventory" required>
            
            <label>Номер дела</label>
            <input type="text" name="case_number" required>
            
            <button type="submit">Отправить заявку</button>
        </form>
        <p><a id="cancelButton" href="index.php">Отмена</a></p>
    </div>
</body>
</html>