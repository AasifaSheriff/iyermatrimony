<?php
/**
 * inc/faq_section.php
 * Shared premium FAQ component — used on index.php and faq.php.
 * Call: include 'inc/faq_section.php';
 * Pass $faq_items array and optional $heading / $sub_heading / $show_cta
 */

if(empty($faq_items)) {
    // Default FAQ data shared on both pages
    $faq_items = [
        [
            'icon' => 'fas fa-shield-alt',
            'q'    => 'Is my personal information safe on Iyer Matrimony?',
            'a'    => 'Absolutely. We use industry-leading AES-256 encryption and strictly follow data privacy laws. Your personal data, photos, and contact information are never shared with third parties without your explicit consent. All profiles are visible only to verified members.'
        ],
        [
            'icon' => 'fas fa-user-check',
            'q'    => 'How long does the verification process take?',
            'a'    => 'Profile verification typically takes 24–48 hours. Our dedicated team manually reviews each profile. Once verified, you\'ll receive an email confirmation and can start browsing and connecting with matches immediately.'
        ],
        [
            'icon' => 'fas fa-om',
            'q'    => 'How does horoscope matching work?',
            'a'    => 'Horoscope matching (Kundli) compares the birth charts of two individuals across 36 points using Rasi, Nakshatra, and Dosham compatibility. You enter your Jathagam details in your profile and our search engine filters matches based on your sign compatibility automatically.'
        ],
        [
            'icon' => 'fas fa-user-minus',
            'q'    => 'Can I delete my profile anytime?',
            'a'    => 'Yes. You can deactivate or permanently delete your profile anytime from your account settings. Upon deletion, all your personal data including photos, horoscope details, and messages will be permanently removed from our servers within 30 days.'
        ],
        [
            'icon' => 'fas fa-rupee-sign',
            'q'    => 'Do you offer refunds?',
            'a'    => 'Yes! We offer a 7-day money-back guarantee if you are not satisfied. Simply contact our support team within 7 days of your subscription start with your registered email and we will process the refund — no questions asked.'
        ],
        [
            'icon' => 'fas fa-unlock-alt',
            'q'    => 'Is registration really free?',
            'a'    => 'Yes! Creating your profile on Iyer Matrimony is completely free. You can fill in your details, add photos, and browse a limited number of profiles at no cost. Premium membership plans unlock unlimited messaging, full profile views, and priority support.'
        ],
        [
            'icon' => 'fas fa-headset',
            'q'    => 'How do I contact support?',
            'a'    => 'You can reach our support team through the Contact Us page, by email at support@iyermatrimony.com, or by phone during business hours (9 AM – 6 PM IST, Mon–Sat). We also have a live chat option for Premium and VIP members.'
        ],
        [
            'icon' => 'fas fa-search-plus',
            'q'    => 'How does advanced profile search work?',
            'a'    => 'Our Advanced Search lets you filter profiles by age, height, education, occupation, annual income, location, Rasi, Nakshatra, Gothram, and Dosham. You can also save your preference settings so matches are automatically suggested to you daily.'
        ],
    ];
}
$heading     = $heading     ?? 'Frequently Asked Questions';
$sub_heading = $sub_heading ?? 'Everything you need to know about Iyer Matrimony';
$show_cta    = $show_cta    ?? true;
?>

<style>
/* ── Premium FAQ Component ─────────────────────────── */
.faq-component { max-width: 860px; margin: 0 auto; }

.faq-component .faq-item {
    background: white;
    border-radius: 14px;
    margin-bottom: 14px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    border: 1px solid #f0e8e8;
    overflow: hidden;
    transition: box-shadow .3s ease, transform .25s ease;
}
.faq-component .faq-item:hover {
    box-shadow: 0 6px 24px rgba(139,0,0,0.10);
    transform: translateY(-2px);
}
.faq-component .faq-item.faq-open {
    border-color: #8B0000;
    box-shadow: 0 6px 24px rgba(139,0,0,0.13);
}

.faq-component .faq-question {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px 24px;
    cursor: pointer;
    font-weight: 600;
    font-size: 1rem;
    border-bottom: none;
    user-select: none;
    transition: background .2s;
}
.faq-component .faq-question:hover { background: #fff8f8; }
.faq-component .faq-item.faq-open .faq-question { background: #fff8f8; }

.faq-component .faq-q-icon {
    width: 40px; height: 40px; flex-shrink: 0;
    background: linear-gradient(135deg, #8B0000, #B22222);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: .9rem;
    transition: transform .3s ease;
}
.faq-component .faq-item.faq-open .faq-q-icon { transform: scale(1.1); }

.faq-component .faq-q-text { flex: 1; color: #222; }
.faq-component .faq-item.faq-open .faq-q-text { color: #8B0000; }

.faq-component .faq-toggle-icon {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 800;
    color: #8B0000;
    transition: all .3s cubic-bezier(0.4, 0, 0.2, 1);
}
.faq-component .faq-item.faq-open .faq-toggle-icon {
    background: #8B0000;
    border-color: #8B0000;
    color: white;
}
.faq-component .faq-item.faq-open .faq-toggle-icon i {
    transform: rotate(45deg);
}

.faq-component .faq-answer {
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    transition: max-height 0.4s ease, opacity 0.3s ease, padding 0.4s ease;
    padding: 0 24px 0 80px;
    font-size: 1.05rem;
    line-height: 1.8;
    color: #1a1a1a;
    background: #fffafa;
}
.faq-component .faq-item.faq-open .faq-answer {
    max-height: 1000px !important;
    opacity: 1;
    padding: 15px 24px 30px 80px;
    border-top: 1px solid #f8eeee;
}

/* Search box */
.faq-search-wrap {
    position: relative;
    max-width: 500px;
    margin: 0 auto 30px;
}
.faq-search-wrap input {
    width: 100%;
    padding: 14px 20px 14px 50px;
    border: 2px solid #f0e8e8;
    border-radius: 50px;
    font-size: 1rem;
    outline: none;
    transition: border-color .25s;
    background: white;
}
.faq-search-wrap input:focus { border-color: #8B0000; }
.faq-search-wrap .faq-search-icon {
    position: absolute;
    left: 18px; top: 50%;
    transform: translateY(-50%);
    color: #aaa; font-size: 1rem;
}

/* No results */
.faq-no-results {
    text-align: center; padding: 30px; color: #aaa;
    display: none;
}
.faq-no-results i { font-size: 2rem; margin-bottom: 10px; display: block; }

/* Category tabs */
.faq-cats {
    display: flex; gap: 8px; flex-wrap: wrap;
    justify-content: center; margin-bottom: 28px;
}
.faq-cat-btn {
    padding: 6px 18px; border: 2px solid #e0d0d0;
    background: white; border-radius: 30px;
    font-size: .85rem; font-weight: 600; color: #888;
    cursor: pointer; transition: all .2s;
}
.faq-cat-btn:hover, .faq-cat-btn.active {
    background: #8B0000; color: white; border-color: #8B0000;
}

/* CTA at bottom */
.faq-cta {
    text-align: center;
    margin-top: 36px;
    padding: 30px;
    background: linear-gradient(135deg, #fff8f8, #fff);
    border: 1px dashed #d0a0a0;
    border-radius: 14px;
}
.faq-cta p { color: #666; margin-bottom: 12px; }

@media (max-width: 600px) {
    .faq-component .faq-question { padding: 16px 18px; gap: 12px; }
    .faq-component .faq-answer { padding: 0 18px 0 18px; }
    .faq-component .faq-item.faq-open .faq-answer { padding: 0 18px 16px; }
    .faq-component .faq-q-icon { display: none; }
}
</style>

<div class="faq-component" id="faqComponent">

    <!-- Search box -->
    <div class="faq-search-wrap">
        <i class="fas fa-search faq-search-icon"></i>
        <input type="text" id="faqSearch" placeholder="Search your question here…" autocomplete="off">
    </div>

    <!-- Items -->
    <?php foreach($faq_items as $i => $item): ?>
    <div class="faq-item" data-index="<?php echo $i; ?>">
        <div class="faq-question">
            <div class="faq-q-icon"><i class="<?php echo $item['icon']; ?>"></i></div>
            <span class="faq-q-text"><?php echo htmlspecialchars($item['q']); ?></span>
            <div class="faq-toggle-icon">
                <span class="toggle-label" style="text-transform: uppercase; letter-spacing: 0.5px;">OPEN</span>
                <i class="fas fa-plus"></i>
            </div>
        </div>
        <div class="faq-answer"><?php echo htmlspecialchars($item['a']); ?></div>
    </div>
    <?php endforeach; ?>

    <div class="faq-no-results" id="faqNoResults">
        <i class="fas fa-search"></i>
        No questions found for "<span id="faqNoResultsTerm"></span>".
        <br><a href="contact.php" style="color:#8B0000; margin-top:8px; display:inline-block;">Ask us directly →</a>
    </div>

    <?php if($show_cta): ?>
    <div class="faq-cta">
        <p><strong>Still have questions?</strong> Our support team is happy to help.</p>
        <a href="contact.php" class="btn btn-primary" style="margin-right:10px;">
            <i class="fas fa-headset" style="margin-right:6px;"></i>Contact Support
        </a>
        <a href="register.php" class="btn btn-outline-secondary">
            <i class="fas fa-user-plus" style="margin-right:6px;"></i>Register Free
        </a>
    </div>
    <?php endif; ?>
</div>

<script>
(function() {
    'use strict';
    // ── Accordion Logic ──────────────────────────
    document.querySelectorAll('#faqComponent .faq-question').forEach(function(q) {
        q.addEventListener('click', function() {
            var item   = this.closest('.faq-item');
            var isOpen = item.classList.contains('faq-open');
            // Close all
            document.querySelectorAll('#faqComponent .faq-item').forEach(function(el) {
                el.classList.remove('faq-open');
            });
            // Toggle current
            if (!isOpen) {
                item.classList.add('faq-open');
                var label = item.querySelector('.toggle-label');
                if(label) label.textContent = 'CLOSE';
            } else {
                var label = item.querySelector('.toggle-label');
                if(label) label.textContent = 'OPEN';
            }

            // Also reset other labels
            document.querySelectorAll('#faqComponent .faq-item').forEach(function(el) {
                if (el !== item) {
                    var l = el.querySelector('.toggle-label');
                    if(l) l.textContent = 'OPEN';
                }
            });
        });
    });

    // ── Live Search ──────────────────────────────
    var searchInput  = document.getElementById('faqSearch');
    var noResults    = document.getElementById('faqNoResults');
    var noResultsTerm = document.getElementById('faqNoResultsTerm');
    var items        = document.querySelectorAll('#faqComponent .faq-item');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            var term    = this.value.toLowerCase().trim();
            var visible = 0;

            items.forEach(function(item) {
                var q = item.querySelector('.faq-q-text').textContent.toLowerCase();
                var a = item.querySelector('.faq-answer').textContent.toLowerCase();
                if (!term || q.includes(term) || a.includes(term)) {
                    item.style.display = '';
                    visible++;
                } else {
                    item.style.display  = 'none';
                    item.classList.remove('faq-open');
                }
            });

            if (noResults) {
                noResults.style.display = (visible === 0 && term) ? 'block' : 'none';
                if (noResultsTerm) noResultsTerm.textContent = term;
            }
        });

        // Clear search on Escape
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                this.value = '';
                this.dispatchEvent(new Event('input'));
            }
        });
    }

    // ── Open first item by default ───────────────
    // var firstItem = document.querySelector('#faqComponent .faq-item');
    // if (firstItem) firstItem.classList.add('faq-open');
})();
</script>
