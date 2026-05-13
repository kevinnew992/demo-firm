<?php
/** Non-blocking Google Fonts — avoids hanging window "load" when fonts.googleapis.com is slow or blocked */
$novaGoogleFontsHref = 'https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Syne:wght@600;700;800&display=swap';
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="style" href="<?= htmlspecialchars($novaGoogleFontsHref, ENT_QUOTES, 'UTF-8') ?>" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="<?= htmlspecialchars($novaGoogleFontsHref, ENT_QUOTES, 'UTF-8') ?>"></noscript>
