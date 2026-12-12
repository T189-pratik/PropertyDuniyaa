
<?php

require __DIR__.'/includes/bootstrap.php';

require_login();
verify_csrf();

$id = (int)($_POST['property_id'] ?? 0);
$userId = current_user()['id'];

if ($id <= 0) {
    flash('Invalid property.');
    header('Location: index.php');
    exit;
}

$st = $pdo->prepare(
    'SELECT 1 FROM favourites
     WHERE user_id = ? AND property_id = ?
     LIMIT 1'
);

$st->execute([$userId, $id]);

if ($st->fetchColumn()) {

    $pdo->prepare(
        'DELETE FROM favourites
         WHERE user_id = ? AND property_id = ?'
    )->execute([$userId, $id]);

    flash('Removed from favourites.');

} else {

    $pdo->prepare(
        'INSERT IGNORE INTO favourites (user_id, property_id)
         VALUES (?, ?)'
    )->execute([$userId, $id]);

    flash('Added to favourites.');
}

header('Location: property.php?id='.$id);
exit;

?>
