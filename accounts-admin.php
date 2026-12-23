<?php
require_once 'auth.php';
require_once 'db.php';

requireRole(['admin']);
$user = currentUser();
$error = '';
$notice = '';

if (empty($_SESSION['accounts_csrf_token'])) {
    $_SESSION['accounts_csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : '';
    $accountIdInput = $_POST['account_id'] ?? '';
    $accountId = is_scalar($accountIdInput) ? filter_var((string) $accountIdInput, FILTER_VALIDATE_INT) : false;
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';

    if (!hash_equals($_SESSION['accounts_csrf_token'], $submittedToken)) {
        http_response_code(403);
        $error = 'La demande a expiré. Rechargez la page et réessayez.';
    } elseif ($accountId === false || $accountId < 1 || !in_array($action, ['activate', 'deactivate'], true)) {
        $error = 'La demande de modification est invalide.';
    } else {
        $accountQuery = db()->prepare('SELECT id, email, role, is_active FROM accounts WHERE id = ? LIMIT 1');
        $accountQuery->bind_param('i', $accountId);
        $accountQuery->execute();
        $account = $accountQuery->get_result()->fetch_assoc();

        if (!$account) {
            $error = 'Ce compte est introuvable.';
        } elseif ($action === 'deactivate' && strcasecmp($account['email'], $user['email'] ?? '') === 0) {
            $error = 'Vous ne pouvez pas désactiver votre propre compte.';
        } elseif ($action === 'deactivate' && $account['role'] === 'admin') {
            $activeAdmins = db()->query("SELECT COUNT(*) AS admin_count FROM accounts WHERE role = 'admin' AND is_active = 1")->fetch_assoc();
            if ((int) $activeAdmins['admin_count'] <= 1) {
                $error = 'Le dernier compte administrateur actif ne peut pas être désactivé.';
            }
        }

        if ($error === '') {
            $isActive = $action === 'activate' ? 1 : 0;
            $update = db()->prepare('UPDATE accounts SET is_active = ? WHERE id = ?');
            $update->bind_param('ii', $isActive, $accountId);
            $update->execute();
            $notice = $isActive ? 'Le compte a été activé.' : 'Le compte a été désactivé.';
        }
    }
}

$accounts = db()->query('SELECT id, full_name, email, role, is_active, created_at FROM accounts ORDER BY created_at DESC, id DESC')->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des comptes - AJCDI</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="admin-brand"><span class="mark">A</span><div><strong>AJCDI</strong><small>Portail interne</small></div></div>
            <nav class="admin-nav">
                <a href="dashboard.php"><span class="nav-icon">▦</span><span>Tableau de bord</span></a>
                <a href="registrations.php"><span class="nav-icon">✓</span><span>Candidatures</span></a>
                <a class="active" href="accounts-admin.php"><span class="nav-icon">♙</span><span>Comptes</span></a>
                <a href="staff.php"><span class="nav-icon">◎</span><span>Personnel</span></a>
                <a href="projects-admin.php"><span class="nav-icon">◇</span><span>Projets</span></a>
                <a href="documents.php"><span class="nav-icon">▤</span><span>Documents</span></a>
            </nav>
        </aside>
        <main class="admin-main">
            <header class="admin-topbar">
                <h1>Gestion des comptes</h1>
                <div class="user-chip"><div class="user-avatar"><?= htmlspecialchars($user['initials']) ?></div><div><strong><?= htmlspecialchars($user['name']) ?></strong><span>Administrateur</span></div><a class="logout" href="logout.php">Déconnexion</a></div>
            </header>
            <div class="admin-content">
                <?php if ($error): ?><div class="alert" role="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                <?php if ($notice): ?><div class="success-notice" role="status"><?= htmlspecialchars($notice) ?></div><?php endif; ?>
                <section class="panel">
                    <h2>Comptes utilisateurs enregistrés</h2>
                    <p>Vous pouvez suspendre ou réactiver les comptes présents dans la base. Les candidatures d’agent ne deviennent pas automatiquement des comptes. Les mots de passe ne sont ni visibles ni envoyés par e-mail.</p>
                    <p>Le compte administrateur principal reste configuré dans les variables privées AJCDI_ADMIN_EMAIL et AJCDI_ADMIN_PASSWORD.</p>
                    <div class="table-scroll">
                        <table class="data-table">
                            <thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>État</th><th>Inscription</th><th>Action</th></tr></thead>
                            <tbody>
                                <?php if (!$accounts): ?>
                                    <tr><td colspan="6">Aucun compte enregistré.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($accounts as $account): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($account['full_name']) ?></td>
                                            <td><?= htmlspecialchars($account['email']) ?></td>
                                            <td><?= htmlspecialchars(ucfirst($account['role'])) ?></td>
                                            <td><span class="badge <?= (int) $account['is_active'] === 1 ? 'green' : '' ?>"><?= (int) $account['is_active'] === 1 ? 'Actif' : 'Suspendu' ?></span></td>
                                            <td><?= htmlspecialchars($account['created_at']) ?></td>
                                            <td>
                                                <form method="post">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['accounts_csrf_token']) ?>">
                                                    <input type="hidden" name="account_id" value="<?= (int) $account['id'] ?>">
                                                    <input type="hidden" name="action" value="<?= (int) $account['is_active'] === 1 ? 'deactivate' : 'activate' ?>">
                                                    <button type="submit"><?= (int) $account['is_active'] === 1 ? 'Suspendre' : 'Réactiver' ?></button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
