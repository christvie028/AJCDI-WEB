<?php
require_once __DIR__ . '/smtp.php';
require_once __DIR__ . '/db.php';

function recordFailedLoginAttempt(string $ipAddress): void
{
    if (filter_var($ipAddress, FILTER_VALIDATE_IP) === false) {
        error_log('AJCDI security notification skipped: request IP address is invalid or unavailable.');
        return;
    }

    $connection = db();
    $cleanupAttempts = $connection->prepare('DELETE FROM security_login_attempts WHERE attempted_at < DATE_SUB(CURRENT_TIMESTAMP, INTERVAL 30 DAY)');
    $cleanupAttempts->execute();
    $cleanupAlerts = $connection->prepare('DELETE FROM security_login_alerts WHERE last_alerted_at < DATE_SUB(CURRENT_TIMESTAMP, INTERVAL 90 DAY)');
    $cleanupAlerts->execute();

    $insertAttempt = $connection->prepare('INSERT INTO security_login_attempts (ip_address) VALUES (?)');
    $insertAttempt->bind_param('s', $ipAddress);
    $insertAttempt->execute();

    $countAttempts = $connection->prepare('SELECT COUNT(*) AS failure_count FROM security_login_attempts WHERE ip_address = ? AND attempted_at >= DATE_SUB(CURRENT_TIMESTAMP, INTERVAL 10 MINUTE)');
    $countAttempts->bind_param('s', $ipAddress);
    $countAttempts->execute();
    $failureCount = (int) $countAttempts->get_result()->fetch_assoc()['failure_count'];

    if ($failureCount < 5) {
        return;
    }

    $ensureAlert = $connection->prepare('INSERT INTO security_login_alerts (ip_address) VALUES (?) ON DUPLICATE KEY UPDATE ip_address = ?');
    $ensureAlert->bind_param('ss', $ipAddress, $ipAddress);
    $ensureAlert->execute();

    $claimAlert = $connection->prepare('UPDATE security_login_alerts SET last_alerted_at = CURRENT_TIMESTAMP WHERE ip_address = ? AND last_alerted_at < DATE_SUB(CURRENT_TIMESTAMP, INTERVAL 30 MINUTE)');
    $claimAlert->bind_param('s', $ipAddress);
    $claimAlert->execute();

    if ($claimAlert->affected_rows !== 1) {
        return;
    }

    try {
        sendSecurityAlert(smtpConfig()['security_alert_recipient'], $ipAddress, $failureCount);
    } catch (Exception $exception) {
        error_log('AJCDI security notification email failed: ' . $exception->getMessage());
    }
}
