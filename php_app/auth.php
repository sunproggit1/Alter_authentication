<?php

function current_user(): ?array
{
    ensure_session_started();
    return $_SESSION['user'] ?? null;
}

function logout_user(): void
{
    ensure_session_started();
    $_SESSION = [];
    session_destroy();
}

function register_user(array $config, string $email, string $password): array
{
    $errors = [];
    $email = trim($email);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный email.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Пароль должен содержать не менее 8 символов.';
    }

    if ($errors) {
        return $errors;
    }

    try {
        $db = get_db($config);
    } catch (Throwable $e) {
        error_log('DB connection error during register: ' . $e->getMessage());
        throw new RuntimeException('Не удалось подключиться к базе данных. Проверьте .env и что таблица php_users существует.');
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $db->prepare('INSERT INTO php_users (email, password_hash) VALUES (:email, :password_hash)');
        $stmt->execute([
            ':email' => $email,
            ':password_hash' => $passwordHash,
        ]);
    } catch (PDOException $e) {
        // 23505 — нарушение уникальности в PostgreSQL
        if ($e->getCode() === '23505') {
            return ['Пользователь с таким email уже зарегистрирован.'];
        }
        error_log('DB error during register: ' . $e->getMessage());
        throw new RuntimeException('Ошибка базы данных при регистрации. Попробуйте позже или проверьте, создана ли таблица php_users.');
    }

    return [];
}

function attempt_login(array $config, string $email, string $password): ?array
{
    try {
        $db = get_db($config);
    } catch (Throwable $e) {
        error_log('DB connection error during login: ' . $e->getMessage());
        throw new RuntimeException('Не удалось подключиться к базе данных. Проверьте .env и что таблица php_users существует.');
    }

    try {
        $stmt = $db->prepare('SELECT id, email, password_hash FROM php_users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => trim($email)]);
        $user = $stmt->fetch();
    } catch (PDOException $e) {
        error_log('DB error during login: ' . $e->getMessage());
        throw new RuntimeException('Ошибка базы данных при входе. Убедитесь, что таблица php_users создана.');
    }

    if (!$user) {
        return null;
    }

    if (!password_verify($password, $user['password_hash'])) {
        return null;
    }

    unset($user['password_hash']);
    $_SESSION['user'] = $user;

    return $user;
}
