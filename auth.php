<?php
session_start();

$configuredUsers = [];
$adminEmail = strtolower(trim((string) getenv('AJCDI_ADMIN_EMAIL')));
$adminPassword = getenv('AJCDI_ADMIN_PASSWORD');

if ($adminEmail !== '' && $adminPassword !== false && $adminPassword !== '') {
    $configuredUsers[$adminEmail] = [
        'password' => $adminPassword,
        'name' => 'Administrateur AJCDI',
        'role' => 'admin',
        'initials' => 'AD'
    ];
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: login.php?error=' . urlencode('Veuillez vous connecter pour accéder à cet espace.'));
        exit;
    }

    if (isset($_SESSION['user']['account_id'])) {
        require_once __DIR__ . '/db.php';
        $accountId = (int) $_SESSION['user']['account_id'];
        $account = db()->prepare('SELECT is_active FROM accounts WHERE id = ? LIMIT 1');
        $account->bind_param('i', $accountId);
        $account->execute();
        $accountStatus = $account->get_result()->fetch_assoc();

        if (!$accountStatus || (int) $accountStatus['is_active'] !== 1) {
            $_SESSION = [];
            session_destroy();
            header('Location: login.php?error=' . urlencode('Ce compte est désactivé ou introuvable.'));
            exit;
        }
    }
}

function requireRole(array $roles): void
{
    requireLogin();
    if (!in_array($_SESSION['user']['role'], $roles, true)) {
        http_response_code(403);
        header('Location: dashboard.php?error=' . urlencode('Vous n’avez pas accès à cette page.'));
        exit;
    }
}

function currentUser(): array
{
    return $_SESSION['user'] ?? [];
}
