<?php
require 'config.php';
require 'functions.php';
redirectIfLoggedIn();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (empty($login) || empty($password) || empty($confirm)) {
        $error = 'Заполните все поля!';
    } elseif (mb_strlen($login) < 3) {
        $error = 'Логин должен быть не менее 3 символов';
    } elseif ($password !== $confirm) {
        $error = 'Пароли не совпадают!';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
        $stmt->execute([$login]);
        
        if ($stmt->fetch()) {
            $error = 'Этот логин уже занят';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (login, password_hash, role) VALUES (?, ?, 'user')");
            $stmt->execute([$login, $hash]);
            
            header('Location: login.php');
            exit;
        }
    }
}
?>

<html>
<head>
    <link rel="stylesheet" href="registerstyle.css">
</head>
<body>
    <div class="box">
        <h2>Регистрация</h2>
        
        <?php if ($error): ?>
            <div class="error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="login" placeholder="Логин" value="<?= e($login ?? '') ?>" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <input type="password" name="confirm_password" placeholder="Повторите пароль" required>
            <button type="submit">Зарегистрироваться</button>
        </form>
        
        <p>
            <a href="login.php" id="registerButton">Войти</a>
        </p>
    </div>
</body>
</html>