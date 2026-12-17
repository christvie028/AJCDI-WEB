<?php
function publicHeader(string $title, string $active = ''): void
{
    $links = [
        'about.php' => 'À propos',
        'domains.php' => 'Domaines',
        'projects.php' => 'Projets',
        'team.php' => 'Équipe',
        'partners.php' => 'Partenaires',
        'news.php' => 'Actualités',
        'contact.php' => 'Contact'
    ];
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . htmlspecialchars($title) . ' - AJCDI</title><link rel="stylesheet" href="public.css"></head><body>'; 
    echo '<header class="public-header"><div class="container public-nav"><a class="brand" href="index.php"><img class="brand-logo" src="assets-ajcdi-logo.svg" alt="AJCDI - Développer ensemble"></a><nav class="menu">';
    foreach ($links as $href => $label) {
        $class = $active === $href ? ' class="active"' : '';
        echo '<a' . $class . ' href="' . $href . '">' . $label . '</a>';
    }
    echo '<a class="private-link" href="login.php">Espace privé</a></nav></div></header>'; 
}

function publicFooter(): void
{
    echo '<footer class="public-footer"><div class="container footer-grid"><div><strong>AJCDI</strong><p>Organisation engagée pour le développement local et communautaire.</p></div><div><strong>Navigation</strong><a href="about.php">À propos</a><a href="projects.php">Projets</a><a href="news.php">Actualités</a></div><div><strong>Accès</strong><a href="inscription.php">Inscription</a><a href="contact.php">Contact</a><a href="login.php">Portail privé</a></div></div><div class="container footer-bottom">© ' . date('Y') . ' AJCDI. Tous droits réservés.</div></footer></body></html>';
}

function publicHero(string $label, string $title): void
{
    echo '<section class="page-hero"><div class="container"><p>' . htmlspecialchars($label) . '</p><h1>' . htmlspecialchars($title) . '</h1></div></section>';
}
