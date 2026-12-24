<?php
require_once 'auth.php';
requireLogin();
$user = currentUser();
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Tableau de bord - AJCDI</title><link rel="stylesheet" href="admin.css"></head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <div class="admin-brand"><span class="mark">A</span><div><strong>AJCDI</strong><small>Portail interne</small></div></div>
        <nav class="admin-nav">
            <a class="active" href="dashboard.php"><span class="nav-icon">▦</span><span>Tableau de bord</span></a>
            <a href="activities.php"><span class="nav-icon">✦</span><span>Activités</span></a>
            <a href="registrations.php"><span class="nav-icon">✓</span><span>Candidatures</span></a>
            <?php if ($user['role'] === 'admin'): ?><a href="accounts-admin.php"><span class="nav-icon">♙</span><span>Comptes</span></a><?php endif; ?>
            <a href="staff.php"><span class="nav-icon">◎</span><span>Personnel</span></a>
            <a href="projects-admin.php"><span class="nav-icon">◇</span><span>Projets</span></a>
            <?php if ($user['role'] === 'admin'): ?><a href="documents.php"><span class="nav-icon">▤</span><span>Documents</span></a><?php endif; ?>
        </nav>
    </aside>
    <main class="admin-main">
        <header class="admin-topbar"><h1>Tableau de bord</h1><div class="user-chip"><div class="user-avatar"><?= htmlspecialchars($user['initials']) ?></div><div><strong><?= htmlspecialchars($user['name']) ?></strong><span><?= htmlspecialchars(ucfirst($user['role'])) ?></span></div><a class="logout" href="logout.php">Déconnexion</a></div></header>
        <div class="admin-content">
            <?php if ($error): ?><div class="alert" style="margin-bottom:14px"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <div class="stats-grid">
                <article class="stat-card"><span>Candidatures</span><strong>24</strong><small>6 en attente</small></article>
                <article class="stat-card"><span>Agents actifs</span><strong>18</strong><small>4 départements</small></article>
                <article class="stat-card"><span>Projets</span><strong>7</strong><small>3 en cours</small></article>
                <article class="stat-card"><span>Partenaires</span><strong>5</strong><small>Collaboration active</small></article>
            </div>
            <div class="panel-grid">
                <section class="panel"><h2>Candidatures récentes</h2><table class="data-table"><thead><tr><th>Nom</th><th>Type</th><th>Statut</th></tr></thead><tbody><tr><td>Jean Mukeba</td><td>Agent</td><td><span class="badge">En attente</span></td></tr><tr><td>Sarah Mbuyi</td><td>Membre</td><td><span class="badge green">Validée</span></td></tr><tr><td>Équipe Horizon</td><td>Partenaire</td><td><span class="badge">À étudier</span></td></tr></tbody></table></section>
                <section class="panel"><h2>Activités récentes</h2><div class="activity-list"><div><i>✓</i><p>Rapport mensuel ajouté<small>· Il y a 18 min</small></p></div><div><i>+</i><p>Nouvelle candidature reçue<small>· Il y a 1 h</small></p></div><div><i>◆</i><p>Projet agricole mis à jour<small>· Aujourd’hui</small></p></div></div></section>
            </div>
        </div>
    </main>
</div>
</body>
</html>
