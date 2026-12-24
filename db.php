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
        $connection->query("CREATE TABLE IF NOT EXISTS activities (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            author_account_id INT UNSIGNED NULL,
            title VARCHAR(180) NOT NULL,
            summary VARCHAR(500) NOT NULL,
            body TEXT NOT NULL,
            location VARCHAR(150) NULL,
            event_date DATE NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'draft',
            published_at TIMESTAMP NULL DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_activities_status_date (status, event_date),
            INDEX idx_activities_author (author_account_id)
        )");
    }

    return $connection;
}
