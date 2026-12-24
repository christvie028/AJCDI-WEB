<?php
function publicHeader(string $title, string $active = ''): void
{
    $links = [
        'about.php' => 'À propos',
        'fiche-institutionnelle.html' => 'Fiche institutionnelle',
        'domains.php' => 'Domaines',
        'projects.php' => 'Projets',
        'team.php' => 'Notre approche',
        'partners.php' => 'Partenaires',
        'news.php' => 'Actualités',
        'contact.php' => 'Contact'
    ];
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="description" content="AJCDI, organisation de développement local et communautaire en République démocratique du Congo, présente ses domaines d’action et ses références publiques."><title>' . htmlspecialchars($title) . ' - AJCDI</title><link rel="stylesheet" href="public.css"><link rel="stylesheet" href="public-menu.css"><link rel="stylesheet" href="language.css"></head><body>';
    echo '<header class="public-header"><div class="container public-nav"><a class="brand" href="index.php"><img class="brand-logo" src="assets-ajcdi-logo.jpg" alt="Logo de l’Association des Jeunes Congolais pour le Développement Intégral"></a><button class="public-menu-toggle" type="button" aria-expanded="false" aria-controls="public-menu" aria-label="Menu de navigation"><span></span><span></span><span></span></button><nav class="menu" id="public-menu" aria-label="Navigation principale">';
    foreach ($links as $href => $label) {
        $class = $active === $href ? ' class="active"' : '';
        echo '<a' . $class . ' href="' . $href . '">' . $label . '</a>';
    }
    echo '<a class="private-link" href="login.php">Espace privé</a></nav><label class="language-switcher"><span class="sr-only">Choisir la langue / Choose language / Chagua lugha</span><select data-language-selector aria-label="Choisir la langue / Choose language / Chagua lugha"><option value="fr">Français</option><option value="en">English</option><option value="sw">Kiswahili</option></select></label></div></header>';
}

function publicFooter(): void
{
    echo '<footer class="public-footer"><div class="container footer-grid"><div><a class="brand" href="index.php"><img class="brand-logo" src="assets-ajcdi-logo.jpg" alt="Logo de l’Association des Jeunes Congolais pour le Développement Intégral"></a><p>Développement local et communautaire.</p></div><div><strong>Navigation</strong><a href="about.php">À propos</a><a href="domains.php">Domaines</a><a href="projects.php">Projets</a><a href="team.php">Notre approche</a></div><div><strong>Accès</strong><a href="partners.php">Partenariats</a><a href="contact.php">Contact</a><a href="login.php">Portail privé</a></div><div><strong>Contact AJCDI — Bunia</strong><a href="mailto:ajcdi2020@gmail.com">ajcdi2020@gmail.com</a><a href="tel:+243812006372">+243 812 006 372</a><a href="tel:+243853147040">+243 853 147 040</a><strong>Contact personnel</strong><a href="mailto:malolochristvie028@gmail.com">malolochristvie028@gmail.com</a><a href="tel:+243979743220">+243 979 743 220</a></div></div><div class="container footer-bottom">© ' . date('Y') . ' AJCDI. Tous droits réservés.</div></footer><script src="public-menu.js"></script><script src="language.js"></script></body></html>';
}

function publicHero(string $label, string $title): void
{
    echo '<section class="page-hero"><div class="container"><p>' . htmlspecialchars($label) . '</p><h1>' . htmlspecialchars($title) . '</h1></div></section>';
}
