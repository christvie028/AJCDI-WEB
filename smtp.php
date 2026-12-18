<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

require_once __DIR__ . '/vendor/autoload.php';

function smtpConfig(): array
{
    $configPath = __DIR__ . '/mail-config.php';
    $config = is_file($configPath) ? require $configPath : [];
    $config = array_replace([
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'username' => 'malolochristvie028@gmail.com',
        'app_password' => '',
        'from_name' => 'AJCDI',
        'otp_recipient' => 'malolochristvie028@gmail.com',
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

    return $config;
}

function createSmtpMailer(array $config): PHPMailer
{
    if ($config['username'] === '' || $config['app_password'] === '') {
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
    return $mailer;
}

function sendOtpEmail(string $recipient, string $code): void
{
    if ($recipient === '') {
        throw new RuntimeException('Adresse de notification non configurée.');
    }

    $config = smtpConfig();
    $mailer = createSmtpMailer($config);
    $mailer->addAddress($recipient);
    $mailer->Subject = 'Code de connexion AJCDI';
    $mailer->isHTML(true);
    $mailer->Body = '<div style="font-family:Arial,sans-serif"><h2>Connexion AJCDI</h2><p>Votre code de vérification est:</p><div style="font-size:28px;font-weight:bold;letter-spacing:6px">' . htmlspecialchars($code) . '</div><p>Ce code expire dans 10 minutes.</p></div>';
    $mailer->AltBody = 'Votre code de vérification AJCDI est ' . $code . '. Il expire dans 10 minutes.';
    $mailer->send();
}

function sendRegistrationNotification(array $registration): void
{
    $config = smtpConfig();
    $recipient = $config['otp_recipient'];
    if ($recipient === '') {
        throw new RuntimeException('Adresse de notification non configurée.');
    }

    $mailer = createSmtpMailer($config);
    $mailer->addAddress($recipient);
    $mailer->Subject = 'Nouvelle candidature AJCDI - ' . $registration['reference'];

    $labels = [
        'reference' => 'Référence',
        'registration_type' => 'Type de candidature',
        'full_name' => 'Nom complet',
        'email' => 'Adresse e-mail',
        'phone' => 'Téléphone',
        'location' => 'Province / Ville',
        'reason' => 'Motif',
    ];
    $rows = '';
    $text = "Nouvelle candidature AJCDI\n\n";

    foreach ($labels as $key => $label) {
        $value = (string) ($registration[$key] ?? '');
        $rows .= '<tr><th align="left">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</th><td>' . nl2br(htmlspecialchars($value, ENT_QUOTES, 'UTF-8')) . '</td></tr>';
        $text .= $label . ': ' . $value . "\n";
    }

    $mailer->isHTML(true);
    $mailer->Body = '<div style="font-family:Arial,sans-serif"><h2>Nouvelle candidature AJCDI</h2><table cellpadding="8" cellspacing="0" border="1" style="border-collapse:collapse">' . $rows . '</table></div>';
    $mailer->AltBody = $text;
    $mailer->send();
}
