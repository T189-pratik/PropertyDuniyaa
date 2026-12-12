
<?php
$basePath = $basePath ?? '';
?>

</main>

<footer class="footer">

    <div class="container footer-grid">

        <!-- BRAND -->
        <div>

            <a class="brand footer-brand" href="<?= $basePath ?>index.php">

                <img
                    src="<?= $basePath ?>assets/images/logo.svg"
                    alt="PropertyDuniya"
                >

                <span class="brand-tag">
                    Find. Buy. Rent. Sell.
                </span>

            </a>

            <p>
                Find your next place with confidence.
                Buy, rent and list properties across
                Mumbai and nearby cities.
            </p>

        </div>

        <!-- EXPLORE -->
        <div>

            <h4>Explore</h4>

            <a href="<?= $basePath ?>properties.php?purpose=buy">
                Buy Property
            </a>

            <a href="<?= $basePath ?>properties.php?purpose=rent">
                Rent Property
            </a>

            <a href="<?= $basePath ?>properties.php?purpose=commercial">
                Commercial
            </a>

            <a href="<?= $basePath ?>post-property.php">
                Post a Property
            </a>

        </div>

        <!-- CONTACT -->
        <div>

            <h4>Contact</h4>

            <a href="tel:7219671826">
                7219671826
            </a>

            <a href="https://wa.me/917219671826"
               target="_blank" rel="noopener">
                WhatsApp
            </a>

            <a href="mailto:tejaswiniandhale92k3@gmail.com">
                tejaswiniandhale92k3@gmail.com
            </a>

            <p>
                Shop No. 8, Bhagirathi Pride Building,
                Manjarli Road, near Sai Krupa Hospital,
                Badlapur West, Maharashtra 421503.
            </p>

        </div>

    </div>

    <div class="copyright">

        © <?= date('Y') ?> PropertyDuniya.
        All rights reserved.

    </div>

</footer>

<script src="<?= $basePath ?>assets/js/app.js"></script>

</body>
</html>
