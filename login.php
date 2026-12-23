<?php
require_once 'auth.php';
require_once 'smtp.php';
require_once 'db.php';
require_once 'security-notifications.php';

$error = $_GET['error'] ?? '';

function logFailedLoginAttempt(): void
{
    try {
        recordFailedLoginAttempt($_SERVER['REMOTE_ADDR'] ?? '');
    } catch (mysqli_sql_exception $exception) {
        error_log('AJCDI security notification storage failed: ' . $exception->getMessage());
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['step'] ?? '') === 'otp') {
    $submittedCode = preg_replace('/[^0-9]/', '', $_POST['otp'] ?? '');

    if (!isset($_SESSION['otp']) || time() > ($_SESSION['otp']['expires'] ?? 0)) {
        $error = 'Le code a expiré. Recommencez la connexion.';
        unset($_SESSION['otp'], $_SESSION['pending_user']);
    } elseif (!hash_equals($_SESSION['otp']['hash'], hash('sha256', $submittedCode))) {
        logFailedLoginAttempt();
        $error = 'Code de vérification incorrect.';
    } else {
        session_regenerate_id(true);
        $_SESSION['user'] = $_SESSION['pending_user'];
        unset($_SESSION['otp'], $_SESSION['pending_user']);
        header('Location: dashboard.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['step'] ?? '') !== 'otp') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $persistentUser = null;
    $persistentAccount = db()->prepare('SELECT id, full_name, email, password_hash, role, is_active FROM accounts WHERE email = ? LIMIT 1');
    $persistentAccount->bind_param('s', $email);
    $persistentAccount->execute();
    $persistentResult = $persistentAccount->get_result();
    $persistentUser = $persistentResult->fetch_assoc();

    if ($persistentUser && (int) $persistentUser['is_active'] === 1 && password_verify($password, $persistentUser['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'account_id' => (int) $persistentUser['id'],
            'email' => $persistentUser['email'],
            'name' => $persistentUser['full_name'],
            'role' => $persistentUser['role'],
            'initials' => strtoupper(substr($persistentUser['full_name'], 0, 2))
        ];
        header('Location: dashboard.php');
        exit;
    }

    if (isset($configuredUsers[$email]) && hash_equals($configuredUsers[$email]['password'], $password)) {
        $code = (string) random_int(100000, 999999);
        $config = smtpConfig();
        $username = $config['username'];
        $appPassword = $config['app_password'];
        $recipient = $config['otp_recipient'];

        try {
            if ($username === '' || $appPassword === '' || $recipient === '') {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'email' => $email,
                    'name' => $configuredUsers[$email]['name'],
                    'role' => $configuredUsers[$email]['role'],
                    'initials' => $configuredUsers[$email]['initials']
                ];
                header('Location: dashboard.php');
                exit;
            }

            sendOtpEmail($recipient, $code);
            $_SESSION['otp'] = ['hash' => hash('sha256', $code), 'expires' => time() + 600];
            $_SESSION['pending_user'] = [
                'email' => $email,
                'name' => $configuredUsers[$email]['name'],
                'role' => $configuredUsers[$email]['role'],
                'initials' => $configuredUsers[$email]['initials']
            ];
        } catch (Throwable $exception) {
            $error = 'L’e-mail n’a pas pu être envoyé. Vérifiez la configuration Gmail.';
        }
    } else {
        logFailedLoginAttempt();
        $error = 'Identifiant ou mot de passe incorrect.';
    }
}

$otpRequested = isset($_SESSION['otp']) && time() <= ($_SESSION['otp']['expires'] ?? 0);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - AJCDI</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="language.css">
</head>
<body>
    <label class="language-switcher auth-language-control"><span class="sr-only">Choisir la langue / Choose language / Chagua lugha</span><select data-language-selector aria-label="Choisir la langue / Choose language / Chagua lugha"><option value="fr">Français</option><option value="en">English</option><option value="sw">Kiswahili</option></select></label>
    <main class="auth-page university-login">
        <section class="auth-visual university-side">
            <a class="auth-brand" href="index.php"><img src="assets-ajcdi-logo.jpg" alt="Logo de l’Association des Jeunes Congolais pour le Développement Intégral"></a>
            <div class="login-visual-copy">
                <p>Plateforme institutionnelle</p>
                <h1>Accès sécurisé à l’organisation.</h1>
                <span>Gestion des candidatures, des équipes et des projets.</span>
            </div>
        </section>
        <section class="auth-panel">
            <form class="login-card" method="post">
                <a class="login-logo" href="index.php" aria-label="Accueil AJCDI">
                    <img src="assets-ajcdi-logo.jpg" alt="Logo de l’Association des Jeunes Congolais pour le Développement Intégral">
                </a>
                <?php if ($otpRequested): ?>
                    <h2>Code de vérification</h2>
                    <p>Entrez le code reçu par e-mail. Il expire dans 10 minutes.</p>
                    <?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                    <input type="hidden" name="step" value="otp">
                    <label>Code à 6 chiffres<input type="text" name="otp" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" placeholder="123456" required></label>
                    <button type="submit">Vérifier le code</button>
                <?php else: ?>
                    <h2>Connexion à votre espace</h2>
                    <p>Accédez à votre portail professionnel AJCDI.</p>
                    <?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                    <input type="hidden" name="step" value="login">
                    <label class="login-label">ADRESSE E-MAIL<input type="email" name="email" placeholder="prenom@ajcdi.org" required></label>
                    <label class="login-label">MOT DE PASSE<div class="password-field"><input type="password" name="password" placeholder="Votre mot de passe" required><button class="password-toggle" type="button" aria-label="Afficher le mot de passe"><span class="eye-icon">◉</span></button></div></label>
                    <div class="login-options"><label class="remember-label"><input type="checkbox" name="remember"><span>Se souvenir de moi</span></label><a href="#" onclick="alert('Contactez l’administration AJCDI pour réinitialiser votre mot de passe.') ; return false;">Mot de passe oublié ?</a></div>
                    <button class="signin-button" type="submit">Se connecter</button>
                    <div class="login-divider"><span>OU</span></div>
                    <a class="payment-button" href="inscription.php">Créer un compte ou soumettre une candidature</a>
                <?php endif; ?>
            </form>
        </section>
    </main>
<script>
const passwordInput = document.querySelector('input[name="password"]');
const passwordToggle = document.querySelector('.password-toggle');
if (passwordInput && passwordToggle) {
    passwordToggle.addEventListener('click', () => {
        const visible = passwordInput.type === 'text';
        passwordInput.type = visible ? 'password' : 'text';
        passwordToggle.innerHTML = visible ? '<span class="eye-icon">◉</span>' : '<span class="eye-icon">◉</span>';
        passwordToggle.setAttribute('aria-label', visible ? 'Afficher le mot de passe' : 'Cacher le mot de passe');
        passwordInput.focus();
    });
}
</script>
<script src="language.js"></script>
</body>
</html>
