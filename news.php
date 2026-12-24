<?php
require_once 'public-layout.php';
require_once 'db.php';

$activities = [];
try {
    $activities = db()->query("SELECT title, summary, body, location, event_date, published_at FROM activities WHERE status = 'published' ORDER BY COALESCE(event_date, DATE(published_at)) DESC, published_at DESC, id DESC")->fetch_all(MYSQLI_ASSOC);
} catch (Throwable $exception) {
    error_log('AJCDI activities could not be loaded: ' . $exception->getMessage());
}

publicHeader('Actualités', 'news.php');
publicHero('Informations', 'Les nouvelles de l’AJCDI');
?>
<section class="page-section">
    <div class="container">
        <?php if (!$activities): ?>
            <div class="notice"><strong>Aucune actualité officielle n’est publiée pour le moment.</strong><p>Cette page accueillera les annonces, activités et informations confirmées par l’AJCDI.</p></div>
        <?php else: ?>
            <div class="cards-grid">
                <?php foreach ($activities as $activity): ?>
                    <article class="card">
                        <div class="card-body">
                            <span class="card-tag">ACTIVITÉ AJCDI<?= $activity['location'] ? ' · ' . htmlspecialchars($activity['location']) : '' ?></span>
                            <h3><?= htmlspecialchars($activity['title']) ?></h3>
                            <?php if ($activity['event_date']): ?><p><strong><?= htmlspecialchars($activity['event_date']) ?></strong></p><?php endif; ?>
                            <p><?= nl2br(htmlspecialchars($activity['summary'])) ?></p>
                            <details><summary>Lire l’activité</summary><p><?= nl2br(htmlspecialchars($activity['body'])) ?></p></details>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <p style="margin-top:24px">Pour proposer une collaboration ou demander une information, <a href="contact.php">contactez l’organisation</a>.</p>
    </div>
</section>
<?php publicFooter(); ?>
