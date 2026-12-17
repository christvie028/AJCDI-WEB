<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function db(): mysqli
{
    static $connection = null;

    if ($connection === null) {
        $connection = new mysqli('127.0.0.1', 'root', '', 'ajcdi');
        $connection->set_charset('utf8mb4');
    }

    return $connection;
}
