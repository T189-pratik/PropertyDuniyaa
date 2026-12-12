
<?php
require __DIR__.'/includes/bootstrap.php';

$id = (int)($_GET['id'] ?? 0);

$st = $pdo->prepare("
    SELECT p.*, 
           u.name AS owner, 
           u.phone AS owner_phone
    FROM properties p
    JOIN users u ON u.id = p.user_id
    WHERE p.id = ?
    AND (p.status = 'approved' OR p.user_id = ?)
");

$st->execute([
    $id,
    current_user()['id'] ?? 0
]);

$p = $st->fetch();

if (!$p) {
    http_response_code(404);
    exit('Property not found or not yet approved.');
}

$imgs = $pdo->prepare(
    'SELECT image_path FROM property_images WHERE property_id = ?'
);

$imgs->execute([$id]);
$images = $imgs->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = $p['title'];

require __DIR__.'/includes/header.php';
?>

<section class="container section">

<a href="properties.php" class="back-link">
    ← Back to properties
</a>

<div class="detail-head">
    <div>
        <span class="eyebrow">
            <?= e(ucfirst($p['purpose'])) ?> ·
            <?= e($p['property_type']) ?>
        </span>

        <h1><?= e($p['title']) ?></h1>

        <p class="muted">
            ⌖ <?= e($p['locality']) ?>
            <?= $p['locality'] ? ', ' : '' ?>
            <?= e($p['city']) ?>,
            <?= e($p['state']) ?>
        </p>
    </div>

    <div class="detail-price">
        <?= money($p['price']) ?>
        <?= $p['purpose'] === 'rent' ? ' / month' : '' ?>
    </div>
</div>

<div class="gallery">
    <?php foreach (($images ?: ['assets/images/property-placeholder.svg']) as $img): ?>
        <img src="<?= e($img) ?>" alt="Property photo">
    <?php endforeach; ?>
</div>

<div class="detail-layout">

    <article class="detail-content">

        <h2>Property overview</h2>

        <div class="facts">
            <span><?= (int)$p['bedrooms'] ?> Bedrooms</span>
            <span><?= (int)$p['bathrooms'] ?> Bathrooms</span>
            <span><?= e($p['area_sqft']) ?> sq.ft.</span>
            <span><?= e($p['property_type']) ?></span>
        </div>

        <h2>Description</h2>

        <p><?= nl2br(e($p['description'])) ?></p>

    </article>

    <aside class="contact-card">

        <h3>Interested in this property?</h3>

        <p>Contact the listing owner directly.</p>

        <b><?= e($p['owner']) ?></b>

        <a class="btn btn-blue"
           href="tel:<?= e($p['owner_phone']) ?>">
            ☎ Call owner
        </a>

        <a class="btn btn-green"
           target="_blank"
           rel="noopener"
           href="https://wa.me/91<?= preg_replace('/\D/','',$p['owner_phone']) ?>?text=<?= urlencode('I am interested in '.$p['title'].' on PropertyDuniya.') ?>">
            WhatsApp
        </a>

        <?php if (logged_in()): ?>

            <form method="post" action="favorite.php">

                <input type="hidden" name="csrf"
                       value="<?= e(csrf_token()) ?>">

                <input type="hidden" name="property_id"
                       value="<?= $id ?>">

                <button class="btn btn-light" type="submit">
                    ♡ Save to favourites
                </button>

            </form>

        <?php endif; ?>

    </aside>

</div>

</section>

<?php require __DIR__.'/includes/footer.php'; ?>
