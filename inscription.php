<?php
require_once 'public-layout.php';
require_once 'db.php';
require_once 'smtp.php';

$confirmation = '';
$error = '';
$mailWarning = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = trim($_POST['type'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $password = $_POST['password'] ?? '';

    $allowedTypes = ['Membre', 'Agent / Volontaire', 'Bénéficiaire', 'Partenaire'];

    if (!in_array($type, $allowedTypes, true) || $name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || $location === '') {
        $error = 'Veuillez remplir correctement tous les champs obligatoires.';
    } elseif ($type === 'Membre' && strlen($password) < 8) {
        $error = 'Pour créer un compte membre, choisissez un mot de passe d’au moins 8 caractères.';
    } else {
        try {
            $reference = 'AJC-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
            $stmt = db()->prepare('INSERT INTO registrations (reference, registration_type, full_name, email, phone, location, reason) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('sssssss', $reference, $type, $name, $email, $phone, $location, $message);
            $stmt->execute();

            if ($type === 'Membre') {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                $account = db()->prepare('INSERT INTO accounts (full_name, email, password_hash, role, is_active) VALUES (?, ?, ?, ?, 1)');
                $role = 'member';
                $account->bind_param('ssss', $name, $email, $passwordHash, $role);
                $account->execute();

                $confirmation = 'Compte membre créé. Votre référence est ' . $reference . '. Vous pouvez maintenant vous connecter.';
            } else {
                $confirmation = 'Candidature enregistrée. Votre référence est ' . $reference . '. Le compte sera activé après validation administrative.';
            }

            try {
                sendRegistrationNotification([
                    'reference' => $reference,
                    'registration_type' => $type,
                    'full_name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'location' => $location,
                    'reason' => $message,
                ]);
            } catch (Throwable $mailException) {
                error_log('AJCDI registration notification failed: ' . $mailException->getMessage());
                $mailWarning = 'La candidature est enregistrée, mais l’e-mail de notification n’a pas pu être envoyé.';
            }
        } catch (Throwable $exception) {
            $error = 'La candidature n’a pas pu être enregistrée. Vérifiez que MySQL est démarré.';
        }
    }
}

publicHeader('Inscription');
publicHero('Rejoignez-nous','Formulaire d’inscription');
?>
<section class="page-section"><div class="container form-wrap"><div><h2>Choisissez votre parcours</h2><p>Vous pouvez déposer une candidature comme membre, agent, bénéficiaire ou partenaire. Vous recevrez une référence unique à conserver.</p></div><form class="public-form" method="post">
<?php if ($confirmation): ?><div class="notice" style="margin-bottom:14px"><?= htmlspecialchars($confirmation) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert" style="margin-bottom:14px"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if ($mailWarning): ?><div class="alert" style="margin-bottom:14px"><?= htmlspecialchars($mailWarning) ?></div><?php endif; ?>
<label>Type d’inscription<select name="type" required><option value="">Sélectionner</option><option value="Membre">Membre</option><option value="Agent / Volontaire">Agent / Volontaire</option><option value="Bénéficiaire">Bénéficiaire</option><option value="Partenaire">Partenaire</option></select></label><label>Nom complet<input name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required></label><label>Adresse e-mail<input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required></label><label>Téléphone<input name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required></label><label>Province / Ville<input name="location" value="<?= htmlspecialchars($_POST['location'] ?? '') ?>" required></label><label>Mot de passe<input type="password" name="password" minlength="8" autocomplete="new-password" placeholder="Obligatoire pour un compte membre"></label><small>Les membres doivent choisir un mot de passe d’au moins 8 caractères. Il reste confidentiel et n’est jamais transmis par e-mail.</small><label>Motif<textarea name="message"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea></label><button type="submit">Créer le compte ou soumettre la candidature</button></form></div></section>
<?php publicFooter(); ?>