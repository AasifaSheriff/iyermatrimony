<?php
require_once __DIR__.'/inc/config.php';
require_once 'inc/header.php';
?>

<div class="container">

    <div style="background: white; padding: 40px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); line-height: 1.8;">
        <h3 style="color: var(--primary); margin-bottom: 20px;">Our Heritage</h3>
        <p class="mb-4">
            Founded with the deep-rooted belief in the sanctity of traditional Iyer marriages, Iyer Matrimony has been completely devoted to serving the Tamil Brahmin Iyer community worldwide. We understand that an Iyer wedding is not just the union of two individuals, but the coming together of two families, traditions, and values.
        </p>

        <h3 style="color: var(--primary); margin-bottom: 20px;">Our Mission</h3>
        <p class="mb-4">
            Our mission is simple: to provide a secure, trustworthy, and technologically advanced platform that helps our community members find their life partners while respecting the astrological and cultural precedents that have guided our families for generations.
        </p>

        <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-top: 40px;">
            <div style="flex: 1; min-width: 250px; background: var(--bg-alt); padding: 20px; border-radius: var(--radius); border-left: 4px solid var(--secondary);">
                <h4 style="margin-bottom: 10px;">Authenticity</h4>
                <p>We mandate thorough phone verification and profile checks to maintain a clean database.</p>
            </div>
            <div style="flex: 1; min-width: 250px; background: var(--bg-alt); padding: 20px; border-radius: var(--radius); border-left: 4px solid var(--secondary);">
                <h4 style="margin-bottom: 10px;">Astrology Focus</h4>
                <p>Comprehensive Jathakam/Horoscope details form the core of our matching algorithm.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>
