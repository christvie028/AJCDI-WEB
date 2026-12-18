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
        $sslEnabled = filter_var(getenv('AJCDI_DB_SSL') ?: 'false', FILTER_VALIDATE_BOOLEAN);

        $connection = mysqli_init();
        $connection->options(MYSQLI_OPT_CONNECT_TIMEOUT, 10);

        $clientFlags = 0;
        if ($sslEnabled) {
            $caPath = getenv('AJCDI_DB_SSL_CA') ?: '/etc/ssl/certs';
            $connection->ssl_set(null, null, null, $caPath, null);
            $clientFlags = MYSQLI_CLIENT_SSL;
        }

        $connection->real_connect(
            $host,
            $user,
            $password === false ? '' : $password,
            $database,
            (int) $port,
            null,
            $clientFlags
        );
        $connection->set_charset('utf8mb4');
    }

    return $connection;
}
