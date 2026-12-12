
<?php
$isAdminPage = strpos(
    str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? ''),
    '/admin/'
) !== false;

$basePath = $isAdminPage ? '../' : '';

$pageTitle = $pageTitle ?? 'PropertyDuniya | Find. Buy. Rent. Sell.';
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title><?= e($pageTitle) ?> | PropertyDuniya</title>

<meta name="description" content="Discover properties to buy or rent across Mumbai, Thane and nearby locations with PropertyDuniya.">

<link rel="icon" href="<?= $basePath ?>assets/images/logo.svg" type="image/svg+xml">

<!-- Main Website CSS -->
<link rel="stylesheet" href="<?= $basePath ?>assets/css/style.css">

</head>
<body>

<!-- TOP CONTACT BAR -->
<div class="topbar">
    <div class="container topbar-inner">

        <div class="top-contact">

            <a href="tel:7219671826">
                ☎ <span>7219671826</span>
            </a>

            <a href="https://wa.me/917219671826" target="_blank" rel="noopener">
                ◉ <span>WhatsApp</span>
            </a>

            <a href="mailto:tejaswiniandhale92k3@gmail.com">
                ✉ <span>Email</span>
            </a>

        </div>

        <div class="top-social">

            <a href="https://www.google.com/maps/search/?api=1&query=Bhagirathi+Pride+Manjarli+Badlapur+West+Maharashtra+421503" target="_blank" rel="noopener">
                ⌖ <span>Office Location</span>
            </a>

            <a href="https://www.instagram.com/" target="_blank" rel="noopener">
                ◎ <span>Instagram</span>
            </a>

            <a href="https://www.facebook.com/" target="_blank" rel="noopener">
                f <span>Facebook</span>
            </a>

            <a href="https://www.youtube.com/" target="_blank" rel="noopener">
                ▶ <span>YouTube</span>
            </a>

        </div>
    </div>
</div>

<!-- MAIN HEADER -->
<header class="site-header">

    <div class="container nav-wrap">

        <a class="brand" href="<?= $basePath ?>index.php">

            <img src="<?= $basePath ?>assets/images/logo.svg" alt="PropertyDuniya">

            <span class="brand-tag">
                Find. Buy. Rent. Sell.
            </span>

        </a>

        <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">
            ☰
        </button>

        <nav class="main-nav">

            <a href="<?= $basePath ?>index.php">Home</a>

            <a href="<?= $basePath ?>properties.php?purpose=buy">Buy</a>

            <a href="<?= $basePath ?>properties.php?purpose=rent">Rent</a>

            <a href="<?= $basePath ?>properties.php?purpose=commercial">Commercial</a>

            <a href="<?= $basePath ?>properties.php">Properties</a>

            <?php if (logged_in()): ?>

                <a href="<?= $basePath ?>dashboard.php">Dashboard</a>

                <?php if (is_admin()): ?>
                    <a href="<?= $basePath ?>admin/index.php">Admin</a>
                <?php endif; ?>

                <a href="<?= $basePath ?>logout.php">Logout</a>

            <?php else: ?>

                <a href="<?= $basePath ?>login.php">Login</a>

                <a href="<?= $basePath ?>register.php">Register</a>

            <?php endif; ?>

            <a class="btn btn-orange nav-cta" href="<?= $basePath ?>post-property.php">
                Post Property
            </a>

        </nav>

    </div>

</header>

<main>

<?php if ($m = flash()): ?>

    <div class="container">
        <div class="flash">
            <?= e($m) ?>
        </div>
    </div>

<?php endif; ?>
