<?php

function get_db(array $config)
{
    static $connection = null;
    if ($connection !== null) {
        return $connection;
    }

    $dsn = sprintf(
        'pgsql:host=%s;port=%s;dbname=%s',
        $config['db_host'],
        $config['db_port'],
        $config['db_name']
    );

    $connection = new PDO($dsn, $config['db_user'], $config['db_password']);
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    return $connection;
}
