<?php 
require_once __DIR__.'/inc/config.php'; 
require_once 'inc/header.php'; 
?>
<div class="container">
    <div style="background: white; padding: 40px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); line-height: 1.8;">
        <p>Food is central to our culture. Explore authentic, satvik Tamil Brahmin recipes passed down through generations.</p>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
            <div style="padding: 15px; border: 1px solid var(--border-color); border-radius: var(--radius);">
                <h4 style="margin-bottom: 10px; color: var(--primary);">Authentic Sambar</h4>
                <p>The secret to perfectly balanced flavor using homemade rasam powder.</p>
            </div>
            <div style="padding: 15px; border: 1px solid var(--border-color); border-radius: var(--radius);">
                <h4 style="margin-bottom: 10px; color: var(--primary);">Avial</h4>
                <p>A classic mixed vegetable dish cooked with coconut and yogurt.</p>
            </div>
            <div style="padding: 15px; border: 1px solid var(--border-color); border-radius: var(--radius);">
                <h4 style="margin-bottom: 10px; color: var(--primary);">Kalkandu Sadam</h4>
                <p>A sweet, festive rice preparation offered during auspicious occasions.</p>
            </div>
        </div>
    </div>
</div>
<?php require_once 'inc/footer.php'; ?>
