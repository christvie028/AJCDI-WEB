<?php
require_once 'auth.php';
require_once 'db.php';

requireRole(['admin', 'agent']);
$user = currentUser();
$db = db();
$error = '';
$notice = '';

if (empty($_SESSION['activities_csrf_token'])) {
    $_SESSION['activities_csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : '';
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $id = filter_var((string) ($_POST['id'] ?? ''), FILTER_VALIDATE_INT);

    if (!hash_equals($_SESSION['activities_csrf_token'], $token)) {
        $error = 'La demande a expiré. Rechargez la page.';
    } elseif ($action === 'delete' && $id > 0 && $user['role'] !== 'admin') {
        $error = 'Seul l’administrateur peut supprimer une activité.';
    } elseif ($action === 'delete' && $id > 0) {
        $statement = $db->prepare('DELETE FROM activities WHERE id = ?');
        $statement->bind_param('i', $id);
        $statement->execute();
        $notice = 'L’activité a été supprimée.';
    } elseif ($action === 'save') {
        $title = trim((string) ($_POST['title'] ?? ''));
        $summary = trim((string) ($_POST['summary'] ?? ''));
        $body = trim((string) ($_POST['body'] ?? ''));
        $location = trim((string) ($_POST['location'] ?? ''));
        $eventDate = trim((string) ($_POST['event_date'] ?? ''));
        $status = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';

        if ($title === '' || $summary === '' || $body === '') {
            $error = 'Le titre, le résumé et le contenu sont obligatoires.';
        } elseif (strlen($title) > 180 || strlen($summary) > 500 || strlen($body) > 30000 || strlen($location) > 150) {
            $error = 'Un des champs dépasse la longueur autorisée.';
        } elseif ($eventDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $eventDate)) {
            $error = 'La date de l’activité est invalide.';
        } else {
            $authorId = isset($user['account_id']) ? (int) $user['account_id'] : null;
            if ($id > 0) {
                $statement = $db->prepare("UPDATE activities SET title = ?, summary = ?, body = ?, location = NULLIF(?, ''), event_date = NULLIF(?, ''), status = ?, published_at = IF(? = 'published', COALESCE(published_at, CURRENT_TIMESTAMP), NULL) WHERE id = ?");
                $statement->bind_param('sssssssi', $title, $summary, $body, $location, $eventDate, $status, $status, $id);
                $statement->execute();
                $notice = 'L’activité a été mise à jour.';
            } else {
                $statement = $db->prepare("INSERT INTO activities (author_account_id, title, summary, body, location, event_date, status, published_at) VALUES (?, ?, ?, ?, NULLIF(?, ''), NULLIF(?, ''), ?, IF(? = 'published', CURRENT_TIMESTAMP, NULL))");
                $statement->bind_param('isssssss', $authorId, $title, $summary, $body, $location, $eventDate, $status, $status);
                $statement->execute();
                $notice = 'L’activité a été enregistrée.';
            }
        }
    } else {
        $error = 'Action invalide.';
    }
}

$activities = $db->query('SELECT id, title, summary, location, event_date, status, created_at FROM activities ORDER BY created_at DESC, id DESC')->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Activités - AJCDI</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <div class="admin-brand"><span class="mark">A</span><div><strong>AJCDI</strong><small>Portail interne</small></div></div>
        <nav class="admin-nav">
            <a href="dashboard.php"><span class="nav-icon">▦</span><span>Tableau de bord</span></a>
            <a class="active" href="activities.php"><span class="nav-icon">✦</span><span>Activités</span></a>
            <a href="registrations.php"><span class="nav-icon">✓</span><span>Candidatures</span></a>
            <?php if ($user['role'] === 'admin'): ?><a href="accounts-admin.php"><span class="nav-icon">♙</span><span>Comptes</span></a><?php endif; ?>
            <a href="projects-admin.php"><span class="nav-icon">◇</span><span>Projets</span></a>
            <?php if ($user['role'] === 'admin'): ?><a href="documents.php"><span class="nav-icon">▤</span><span>Documents</span></a><?php endif; ?>
        </nav>
    </aside>
    <main class="admin-main">
        <header class="admin-topbar"><h1>Activités AJCDI</h1><div class="user-chip"><div class="user-avatar"><?= htmlspecialchars($user['initials']) ?></div><div><strong><?= htmlspecialchars($user['name']) ?></strong><span><?= htmlspecialchars(ucfirst($user['role'])) ?></span></div><a class="logout" href="logout.php">Déconnexion</a></div></header>
        <div class="admin-content">
            <?php if ($error): ?><div class="alert" role="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <?php if ($notice): ?><div class="success-notice" role="status"><?= htmlspecialchars($notice) ?></div><?php endif; ?>
            <section class="panel">
                <h2>Publier une activité récente</h2>
                <p>En enregistrant une activité comme « Publiée », elle devient visible automatiquement sur la page publique Actualités.</p>
                <form method="post" class="admin-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['activities_csrf_token']) ?>">
                    <input type="hidden" name="action" value="save">
                    <label>Titre<input name="title" maxlength="180" required></label>
                    <label>Résumé<input name="summary" maxlength="500" required></label>
                    <label>Lieu<input name="location" maxlength="150" placeholder="Bunia, Kisangani, ..."></label>
                    <label>Date de l’activité<input type="date" name="event_date"></label>
                    <label>Contenu<textarea name="body" rows="7" maxlength="30000" required></textarea></label>
                    <label>État<select name="status"><option value="draft">Brouillon</option><option value="published">Publier maintenant</option></select></label>
                    <button type="submit">Enregistrer l’activité</button>
                </form>
            </section>
            <section class="panel" style="margin-top:14px">
                <h2>Activités enregistrées</h2>
                <div class="table-scroll"><table class="data-table"><thead><tr><th>Titre</th><th>Lieu</th><th>Date</th><th>État</th><th>Action</th></tr></thead><tbody>
                <?php if (!$activities): ?><tr><td colspan="5">Aucune activité enregistrée.</td></tr><?php else: foreach ($activities as $activity): ?>
                    <tr><td><strong><?= htmlspecialchars($activity['title']) ?></strong><br><small><?= htmlspecialchars($activity['summary']) ?></small></td><td><?= htmlspecialchars($activity['location'] ?: '—') ?></td><td><?= htmlspecialchars($activity['event_date'] ?: '—') ?></td><td><span class="badge <?= $activity['status'] === 'published' ? 'green' : '' ?>"><?= $activity['status'] === 'published' ? 'Publiée' : 'Brouillon' ?></span></td><td><?php if ($user['role'] === 'admin'): ?><form method="post" onsubmit="return confirm('Supprimer cette activité ?');"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['activities_csrf_token']) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $activity['id'] ?>"><button type="submit">Supprimer</button></form><?php else: ?>Publication gérée par l’agent<?php endif; ?></td></tr>
                <?php endforeach; endif; ?></tbody></table></div>
            </section>
        </div>
    </main>
</div>
</body>
</html>
