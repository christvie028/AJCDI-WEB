<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function db(): mysqli
{
    static $connection = null;

    if ($connection === null) {
        $host = getenv('AJCDI_DB_HOST') ?: '127.0.0.1';
        $user = getenv('AJCDI_DB_USER') ?: 'root';
        $password = getenv('AJCDI_DB_PASSWORD');
        $database = getenv('AJCDI_DB_NAME') ?: 'ajcdi';
        $port = getenv('AJCDI_DB_PORT') ?: '3306';

        $connection = new mysqli(
            $host,
            $user,
            $password === false ? '' : $password,
            $database,
            (int) $port
        );
        $connection->set_charset('utf8mb4');
    }

    return $connection;
}
