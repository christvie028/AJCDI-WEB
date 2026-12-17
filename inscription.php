<?php
require_once 'public-layout.php';
require_once 'db.php';

$confirmation = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = trim($_POST['type'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $allowedTypes = ['Membre', 'Agent / Volontaire', 'Bénéficiaire', 'Partenaire'];

    if (!in_array($type, $allowedTypes, true) || $name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || $location === '') {
        $error = 'Veuillez remplir correctement tous les champs obligatoires.';
    } else {
        try {
            $reference = 'AJC-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
            $stmt = db()->prepare('INSERT INTO registrations (reference, registration_type, full_name, email, phone, location, reason) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('sssssss', $reference, $type, $name, $email, $phone, $location, $message);
            $stmt->execute();
            $confirmation = 'Candidature enregistrée. Votre référence est ' . $reference . '.';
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
<label>Type d’inscription<select name="type" required><option value="">Sélectionner</option><option>Membre</option><option>Agent / Volontaire</option><option>Bénéficiaire</option><option>Partenaire</option></select></label><label>Nom complet<input name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required></label><label>Adresse e-mail<input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required></label><label>Téléphone<input name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required></label><label>Province / Ville<input name="location" value="<?= htmlspecialchars($_POST['location'] ?? '') ?>" required></label><label>Motif<textarea name="message"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea></label><button type="submit">Soumettre la candidature</button></form></div></section>
<?php publicFooter(); ?>