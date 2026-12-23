CREATE TABLE IF NOT EXISTS security_login_attempts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_security_attempt_ip_time (ip_address, attempted_at),
    INDEX idx_security_attempt_time (attempted_at)
);

CREATE TABLE IF NOT EXISTS security_login_alerts (
    ip_address VARCHAR(45) PRIMARY KEY,
    last_alerted_at DATETIME NOT NULL DEFAULT '1970-01-01 00:00:00'
);
