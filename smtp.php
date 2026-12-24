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
        'notification_recipient' => 'malolochristvie028@gmail.com',
        'security_alert_recipient' => 'malolochristvie028@gmail.com',
    ], $config);

    foreach ([
        'host' => 'AJCDI_SMTP_HOST',
        'port' => 'AJCDI_SMTP_PORT',
        'username' => 'AJCDI_GMAIL_USERNAME',
        'app_password' => 'AJCDI_GMAIL_APP_PASSWORD',
        'from_name' => 'AJCDI_SMTP_FROM_NAME',
        'otp_recipient' => 'AJCDI_GMAIL_RECIPIENT',
        'notification_recipient' => 'AJCDI_NOTIFICATION_RECIPIENT',
        'security_alert_recipient' => 'AJCDI_SECURITY_ALERT_RECIPIENT',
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

function smtpNotificationRecipients(array $config): array
{
    $configured = $config['notification_recipients'] ?? [
        'malolochristvie028@gmail.com',
        'jeanbonimalolo@gmail.com',
    ];

    if (is_string($configured)) {
        $configured = preg_split('/[,;]+/', $configured) ?: [];
    }

    $recipients = [];
    foreach ($configured as $recipient) {
        $recipient = trim((string) $recipient);
        if ($recipient !== '' && filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            $recipients[strtolower($recipient)] = $recipient;
        }
    }

    return array_values($recipients);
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

function sendSecurityAlert(string $recipient, string $ipAddress, int $failureCount): void
{
    if ($recipient === '') {
        throw new RuntimeException('Adresse de notification non configurée.');
    }

    $mailer = createSmtpMailer(smtpConfig());
    $mailer->addAddress($recipient);
    $mailer->Subject = 'Alerte de sécurité AJCDI : échecs de connexion répétés';
    $mailer->isHTML(true);
    $safeIpAddress = htmlspecialchars($ipAddress, ENT_QUOTES, 'UTF-8');
    $safeFailureCount = htmlspecialchars((string) $failureCount, ENT_QUOTES, 'UTF-8');
    $mailer->Body = '<div style="font-family:Arial,sans-serif"><h2>Échecs de connexion répétés</h2><p>' . $safeFailureCount . ' tentatives de connexion ont échoué depuis l’adresse IP <strong>' . $safeIpAddress . '</strong> en 10 minutes.</p><p>Cette alerte indique des échecs répétés; elle ne confirme pas qu’un compte a été compromis.</p><p>Heure UTC : ' . gmdate('Y-m-d H:i:s') . '</p></div>';
    $mailer->AltBody = $failureCount . ' tentatives de connexion ont échoué depuis l’adresse IP ' . $ipAddress . ' en 10 minutes. Cette alerte ne confirme pas qu’un compte a été compromis. Heure UTC : ' . gmdate('Y-m-d H:i:s');
    $mailer->send();
}

function sendRegistrationNotification(array $registration): void
{
    $config = smtpConfig();
    $recipients = smtpNotificationRecipients($config);
    if (!$recipients) {
        throw new RuntimeException('Aucune adresse de notification configurée.');
    }

    $mailer = createSmtpMailer($config);
    foreach ($recipients as $recipient) {
        $mailer->addAddress($recipient);
    }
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

function sendContactNotification(array $contact): void
{
    $config = smtpConfig();
    $recipients = smtpNotificationRecipients($config);
    if (!$recipients) {
        throw new RuntimeException('Aucune adresse de notification configurée.');
    }

    $mailer = createSmtpMailer($config);
    foreach ($recipients as $recipient) {
        $mailer->addAddress($recipient);
    }
    $mailer->addReplyTo($contact['email'], $contact['name']);
    $mailer->Subject = 'Nouveau message via le site AJCDI';

    $labels = [
        'name' => 'Nom',
        'email' => 'Adresse e-mail',
        'subject' => 'Sujet',
        'message' => 'Message',
    ];
    $rows = '';
    $text = "Nouveau message via le site AJCDI\n\n";

    foreach ($labels as $key => $label) {
        $value = (string) ($contact[$key] ?? '');
        $rows .= '<tr><th align="left">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</th><td>' . nl2br(htmlspecialchars($value, ENT_QUOTES, 'UTF-8')) . '</td></tr>';
        $text .= $label . ': ' . $value . "\n";
    }

    $mailer->isHTML(true);
    $mailer->Body = '<div style="font-family:Arial,sans-serif"><h2>Nouveau message via le site AJCDI</h2><table cellpadding="8" cellspacing="0" border="1" style="border-collapse:collapse">' . $rows . '</table></div>';
    $mailer->AltBody = $text;
    $mailer->send();
}
