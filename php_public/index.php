<?php
require_once __DIR__ . '/../php_app/bootstrap.php';

$action = $_GET['page'] ?? 'home';
$errors = [];
$flashMessage = null;
$user = current_user();

if ($action === 'logout') {
    logout_user();
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if ($action === 'register') {
            $errors = register_user($config, $_POST['email'] ?? '', $_POST['password'] ?? '');
            if (!$errors) {
                $flashMessage = 'Аккаунт создан. Теперь войдите с указанными данными.';
                $action = 'login';
            }
        } elseif ($action === 'login') {
            $user = attempt_login($config, $_POST['email'] ?? '', $_POST['password'] ?? '');
            if (!$user) {
                $errors[] = 'Неверный email или пароль.';
            }
        }
    } catch (RuntimeException $e) {
        $errors[] = $e->getMessage();
    }
}

?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PHP mini-auth</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 2rem auto; max-width: 720px; padding: 0 1rem; line-height: 1.6; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
        nav a { margin-right: 1rem; }
        .card { border: 1px solid #d9d9d9; border-radius: 8px; padding: 1.5rem; background: #fff; }
        form { display: grid; gap: .75rem; }
        label { display: grid; gap: .35rem; }
        input { padding: .65rem .75rem; border: 1px solid #c9c9c9; border-radius: 6px; font-size: 1rem; }
        button { padding: .65rem .85rem; border: none; border-radius: 6px; background: #276ef1; color: #fff; font-size: 1rem; cursor: pointer; }
        button:hover { background: #1d56bb; }
        .errors { background: #fff0f0; border: 1px solid #f5c2c7; padding: 1rem; border-radius: 6px; color: #b02a37; }
        .flash { background: #e7f5ff; border: 1px solid #a5d8ff; padding: 1rem; border-radius: 6px; color: #0b7285; }
        .muted { color: #6c757d; }
    </style>
</head>
<body>
<header>
    <div>
        <strong>PHP mini-auth</strong>
        <div class="muted">PostgreSQL + .env + сессии</div>
    </div>
    <nav>
        <a href="?page=home">Главная</a>
        <?php if ($user): ?>
            <a href="?page=logout">Выйти</a>
        <?php else: ?>
            <a href="?page=login">Войти</a>
            <a href="?page=register">Регистрация</a>
        <?php endif; ?>
    </nav>
</header>

<main class="card">
    <?php if ($errors): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($flashMessage): ?>
        <div class="flash"><?= e($flashMessage) ?></div>
    <?php endif; ?>

    <?php if ($user && $action === 'home'): ?>
        <h1>Здравствуйте, <?= e($user['email']); ?></h1>
        <p>Это минимальное PHP-приложение использует PostgreSQL и переменные окружения из .env. Сюда можно переносить бизнес-логику по мере необходимости.</p>
        <p class="muted">ID пользователя: <?= e((string)$user['id']); ?></p>
    <?php elseif ($action === 'register'): ?>
        <h1>Регистрация</h1>
        <form method="post">
            <label>
                Email
                <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
            </label>
            <label>
                Пароль (мин. 8 символов)
                <input type="password" name="password" required>
            </label>
            <button type="submit">Создать аккаунт</button>
        </form>
    <?php elseif ($action === 'login'): ?>
        <h1>Вход</h1>
        <form method="post">
            <label>
                Email
                <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
            </label>
            <label>
                Пароль
                <input type="password" name="password" required>
            </label>
            <button type="submit">Войти</button>
        </form>
    <?php else: ?>
        <h1>PHP-обёртка для минимального логина</h1>
        <p>Этот экран показывает, что приложение может работать на тарифе без Docker/Django. Оно читает настройки подключения к базе из <code>.env</code>, использует PostgreSQL и сессии PHP.</p>
        <p>Начните с регистрации пользователя, затем войдите, чтобы увидеть приветственный экран. Дальше можно переносить бизнес-логику и шаблоны из текущего проекта.</p>
    <?php endif; ?>
</main>
</body>
</html>
