<?php
require_once 'public-layout.php';
require_once 'smtp.php';

$sent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || strlen($name) > 400 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254 || $subject === '' || $message === '') {
        $error = 'Veuillez remplir correctement tous les champs.';
    } elseif (strlen($subject) > 800 || strlen($message) > 40000) {
        $error = 'Le sujet ou le message est trop long.';
    } else {
        try {
            sendContactNotification([
                'name' => $name,
                'email' => $email,
                'subject' => $subject,
                'message' => $message,
            ]);
            $sent = true;
        } catch (Throwable $mailException) {
            error_log('AJCDI contact email failed: ' . $mailException->getMessage());
            $error = 'Le formulaire est momentanément indisponible côté serveur. L’administration doit vérifier la configuration Gmail SMTP avant de réessayer.';
        }
    }
}

publicHeader('Contact','contact.php');
publicHero('Nous écrire','Échangeons autour de votre demande');
?>
<section class="page-section">
    <div class="container section-grid">
        <div>
            <h2>Contacter l’AJCDI</h2>
            <p>Vous souhaitez obtenir une information, rejoindre l’organisation ou proposer un partenariat&nbsp;? Écrivez-nous en précisant l’objet de votre demande.</p>

            <h3>Contact de l’organisation — Bunia</h3>
            <p><strong>Adresse du bureau</strong><br>
                28 Avenue Shari, Quartier Lumumba, Commune Mbunya, Ville de Bunia, Province de l’Ituri, RDC.
            </p>
            <p><strong>Téléphones du bureau</strong><br>
                <a href="tel:+243812006372">+243 812 006 372</a> ·
                <a href="tel:+243853147040">+243 853 147 040</a>
            </p>
            <p><strong>E-mails de contact</strong><br>
                <a href="mailto:ajcdi2020@gmail.com">ajcdi2020@gmail.com</a><br>
                <a href="mailto:malolochristvie028@gmail.com">malolochristvie028@gmail.com</a>
            </p>
            <h3>Bureau de Kisangani</h3>
            <p><strong>Adresse</strong><br>
                16, Avenue de l’Église, Commune Makiso, Province de la Tshopo, Ville de Kisangani, RDC.
            </p>
            <p><strong>Téléphones</strong><br>+243 990 977 463 · +243 810 517 068</p>
            <p><strong>E-mails officiels</strong><br>
                <a href="mailto:ajcdikis88@yahoo.fr">ajcdikis88@yahoo.fr</a><br>
                <a href="mailto:ajcdi2020@gmail.com">ajcdi2020@gmail.com</a>
            </p>
            <p>L’adresse provient de la page « Nos adresses » publiée par l’AJCDI. Vérifiez son actualité avant un déplacement. <a href="https://ajcdi.blogspot.com/p/nos-adresses.html" target="_blank" rel="noopener noreferrer">Consulter la source AJCDI →</a></p>

            <h3>Contact personnel du responsable</h3>
            <p><a href="mailto:malolochristvie028@gmail.com">malolochristvie028@gmail.com</a><br>
                <a href="tel:+243979743220">+243 979 743 220</a>
            </p>
        </div>
        <form class="public-form" method="post">
            <?php if ($sent): ?><div class="notice" role="status" style="margin-bottom:14px">Votre message a été envoyé. Merci de nous avoir contactés.</div><?php endif; ?>
            <?php if ($error): ?><div class="alert" role="alert" style="margin-bottom:14px"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
            <label>Nom complet<input name="name" maxlength="100" value="<?= htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required></label>
            <label>Adresse e-mail<input type="email" name="email" maxlength="254" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required></label>
            <label>Sujet<input name="subject" maxlength="200" value="<?= htmlspecialchars($_POST['subject'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required></label>
            <label>Message<textarea name="message" maxlength="10000" required><?= htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea></label>
            <button type="submit">Envoyer le message</button>
            <p>Ou appelez le bureau : <a href="tel:+243812006372">+243 812 006 372</a></p>
        </form>
    </div>
</section>
<?php publicFooter(); ?>
