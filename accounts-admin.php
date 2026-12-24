<?php
require_once 'auth.php';
require_once 'db.php';

requireRole(['admin']);
$user = currentUser();
$db = db();
$error = '';
$notice = '';

if (empty($_SESSION['accounts_csrf_token'])) {
    $_SESSION['accounts_csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : '';
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $accountId = filter_var((string) ($_POST['account_id'] ?? ''), FILTER_VALIDATE_INT);
    $newRole = is_string($_POST['role'] ?? null) ? $_POST['role'] : '';

    if (!hash_equals($_SESSION['accounts_csrf_token'], $token)) {
        $error = 'La demande a expiré. Rechargez la page.';
    } elseif ($accountId === false || $accountId < 1) {
        $error = 'Le compte sélectionné est invalide.';
    } else {
        $query = $db->prepare('SELECT id, email, role, is_active FROM accounts WHERE id = ? LIMIT 1');
        $query->bind_param('i', $accountId);
        $query->execute();
        $account = $query->get_result()->fetch_assoc();

        if (!$account) {
            $error = 'Ce compte est introuvable.';
        } elseif (strcasecmp($account['email'], $user['email'] ?? '') === 0) {
            $error = 'Vous ne pouvez pas modifier ou supprimer votre propre compte.';
        } elseif ($action === 'delete') {
            if ($account['role'] === 'admin') {
                $admins = $db->query("SELECT COUNT(*) AS total FROM accounts WHERE role = 'admin'")->fetch_assoc();
                if ((int) $admins['total'] <= 1) {
                    $error = 'Le dernier compte administrateur ne peut pas être supprimé.';
                }
            }
            if ($error === '') {
                $delete = $db->prepare('DELETE FROM accounts WHERE id = ?');
                $delete->bind_param('i', $accountId);
                $delete->execute();
                $notice = 'Le compte a été supprimé définitivement.';
            }
        } elseif ($action === 'toggle') {
            $isActive = (int) $account['is_active'] === 1 ? 0 : 1;
            if ($isActive === 0 && $account['role'] === 'admin') {
                $admins = $db->query("SELECT COUNT(*) AS total FROM accounts WHERE role = 'admin' AND is_active = 1")->fetch_assoc();
                if ((int) $admins['total'] <= 1) {
                    $error = 'Le dernier administrateur actif ne peut pas être bloqué.';
                }
            }
            if ($error === '') {
                $update = $db->prepare('UPDATE accounts SET is_active = ? WHERE id = ?');
                $update->bind_param('ii', $isActive, $accountId);
                $update->execute();
                $notice = $isActive ? 'Le compte a été débloqué.' : 'Le compte a été bloqué.';
            }
        } elseif ($action === 'role' && in_array($newRole, ['member', 'agent', 'admin'], true)) {
            if ($account['role'] === 'admin' && $newRole !== 'admin') {
                $admins = $db->query("SELECT COUNT(*) AS total FROM accounts WHERE role = 'admin' AND is_active = 1")->fetch_assoc();
                if ((int) $admins['total'] <= 1) {
                    $error = 'Le dernier administrateur actif ne peut pas perdre son rôle.';
                }
            }
            if ($error === '') {
                $update = $db->prepare('UPDATE accounts SET role = ? WHERE id = ?');
                $update->bind_param('si', $newRole, $accountId);
                $update->execute();
                $notice = 'Le rôle du compte a été mis à jour.';
            }
        } else {
            $error = 'Action invalide.';
        }
    }
}

$accounts = $db->query('SELECT id, full_name, email, role, is_active, created_at FROM accounts ORDER BY created_at DESC, id DESC')->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Gestion des comptes - AJCDI</title><link rel="stylesheet" href="admin.css"></head>
<body><div class="admin-shell">
<aside class="admin-sidebar"><div class="admin-brand"><span class="mark">A</span><div><strong>AJCDI</strong><small>Portail interne</small></div></div><nav class="admin-nav"><a href="dashboard.php"><span class="nav-icon">▦</span><span>Tableau de bord</span></a><a href="activities.php"><span class="nav-icon">✦</span><span>Activités</span></a><a href="registrations.php"><span class="nav-icon">✓</span><span>Candidatures</span></a><a class="active" href="accounts-admin.php"><span class="nav-icon">♙</span><span>Comptes</span></a><a href="projects-admin.php"><span class="nav-icon">◇</span><span>Projets</span></a><a href="documents.php"><span class="nav-icon">▤</span><span>Documents</span></a></nav></aside>
<main class="admin-main"><header class="admin-topbar"><h1>Gestion complète des comptes</h1><div class="user-chip"><div class="user-avatar"><?= htmlspecialchars($user['initials']) ?></div><div><strong><?= htmlspecialchars($user['name']) ?></strong><span>Administrateur</span></div><a class="logout" href="logout.php">Déconnexion</a></div></header><div class="admin-content">
<?php if ($error): ?><div class="alert" role="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?><?php if ($notice): ?><div class="success-notice" role="status"><?= htmlspecialchars($notice) ?></div><?php endif; ?>
<section class="panel"><h2>Comptes utilisateurs</h2><p>L’administrateur peut attribuer le rôle agent, bloquer temporairement ou supprimer définitivement un compte. Un agent peut publier des activités, mais ne peut pas gérer les comptes.</p><div class="table-scroll"><table class="data-table"><thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>État</th><th>Inscription</th><th>Actions</th></tr></thead><tbody>
<?php if (!$accounts): ?><tr><td colspan="6">Aucun compte enregistré.</td></tr><?php else: foreach ($accounts as $account): ?><tr><td><?= htmlspecialchars($account['full_name']) ?></td><td><?= htmlspecialchars($account['email']) ?></td><td><form method="post"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['accounts_csrf_token']) ?>"><input type="hidden" name="account_id" value="<?= (int) $account['id'] ?>"><input type="hidden" name="action" value="role"><select name="role" onchange="this.form.submit()"><option value="member"<?= $account['role'] === 'member' ? ' selected' : '' ?>>Membre</option><option value="agent"<?= $account['role'] === 'agent' ? ' selected' : '' ?>>Agent</option><option value="admin"<?= $account['role'] === 'admin' ? ' selected' : '' ?>>Administrateur</option></select></form></td><td><span class="badge <?= (int) $account['is_active'] === 1 ? 'green' : '' ?>"><?= (int) $account['is_active'] === 1 ? 'Actif' : 'Bloqué' ?></span></td><td><?= htmlspecialchars($account['created_at']) ?></td><td><form method="post" style="display:inline"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['accounts_csrf_token']) ?>"><input type="hidden" name="account_id" value="<?= (int) $account['id'] ?>"><input type="hidden" name="action" value="toggle"><button type="submit"><?= (int) $account['is_active'] === 1 ? 'Bloquer' : 'Débloquer' ?></button></form> <form method="post" style="display:inline" onsubmit="return confirm('Supprimer définitivement ce compte ?');"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['accounts_csrf_token']) ?>"><input type="hidden" name="account_id" value="<?= (int) $account['id'] ?>"><input type="hidden" name="action" value="delete"><button type="submit">Supprimer</button></form></td></tr><?php endforeach; endif; ?></tbody></table></div></section>
</div></main></div></body></html>
