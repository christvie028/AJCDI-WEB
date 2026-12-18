<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

require_once __DIR__ . '/vendor/autoload.php';

function sendOtpEmail(string $recipient, string $code): void
{
    $configPath = __DIR__ . '/mail-config.php';
    $config = is_file($configPath) ? require $configPath : [];
    $config = array_replace([
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'username' => '',
        'app_password' => '',
        'from_name' => 'AJCDI',
        'otp_recipient' => '',
    ], $config);

    foreach ([
        'host' => 'AJCDI_SMTP_HOST',
        'port' => 'AJCDI_SMTP_PORT',
        'username' => 'AJCDI_GMAIL_USERNAME',
        'app_password' => 'AJCDI_GMAIL_APP_PASSWORD',
        'from_name' => 'AJCDI_SMTP_FROM_NAME',
        'otp_recipient' => 'AJCDI_GMAIL_RECIPIENT',
    ] as $key => $environmentVariable) {
        $value = getenv($environmentVariable);
        if ($value !== false) {
            $config[$key] = $value;
        }
    }

    if ($config['username'] === '' || $config['app_password'] === '' || $recipient === '') {
        throw new RuntimeException('Configuration Gmail incomplète.');
    }

    $mailer = new PHPMailer(true);
    $mailer->isSMTP();
    $mailer->Host = $config['host'];
    $mailer->Port = (int) $config['port'];
    $mailer->SMTPAuth = true;
    $mailer->Username = $config['username'];
    $mailer->Password = $config['app_password'];
    $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mailer->CharSet = 'UTF-8';

    $mailer->setFrom($config['username'], $config['from_name']);
    $mailer->addAddress($recipient);
    $mailer->Subject = 'Code de connexion AJCDI';
    $mailer->isHTML(true);
    $mailer->Body = '<div style="font-family:Arial,sans-serif"><h2>Connexion AJCDI</h2><p>Votre code de vérification est:</p><div style="font-size:28px;font-weight:bold;letter-spacing:6px">' . htmlspecialchars($code) . '</div><p>Ce code expire dans 10 minutes.</p></div>';
    $mailer->AltBody = 'Votre code de vérification AJCDI est ' . $code . '. Il expire dans 10 minutes.';
    $mailer->send();
}
