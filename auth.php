<?php
session_start();

$demoUsers = [
    'malolochristvie028@gmail.com' => [
        'password' => 'malolo2805',
        'name' => 'Administrateur AJCDI',
        'role' => 'admin',
        'initials' => 'AD'
    ],
    'admin@ajcdi.org' => [
        'password' => '12345678',
        'name' => 'Directeur général',
        'role' => 'admin',
        'initials' => 'DG'
    ],
    'agent@ajcdi.org' => [
        'password' => '12345678',
        'name' => 'Agent de terrain',
        'role' => 'agent',
        'initials' => 'AT'
    ],
    'membre@ajcdi.org' => [
        'password' => '12345678',
        'name' => 'Membre AJCDI',
        'role' => 'member',
        'initials' => 'MA'
    ]
];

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
