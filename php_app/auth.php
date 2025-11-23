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

    $db = get_db($config);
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
        throw $e;
    }

    return [];
}

function attempt_login(array $config, string $email, string $password): ?array
{
    $db = get_db($config);
    $stmt = $db->prepare('SELECT id, email, password_hash FROM php_users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => trim($email)]);
    $user = $stmt->fetch();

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
