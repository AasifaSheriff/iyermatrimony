<?php
/**
 * inc/breadcrumb.php
 * Generates a premium hero header and breadcrumb based on the current page.
 */

// Define page titles, subtitles, and icons
$page_map = [
    'index.php'            => ['title' => 'Home', 'icon' => 'fas fa-home', 'subtitle' => 'Find Your Perfect Match'],
    'search.php'           => ['title' => 'Find Your Match', 'icon' => 'fas fa-search', 'subtitle' => 'Browse and connect with compatible Iyer profiles'],
    'prosearch.php'        => ['title' => 'Professional Search', 'icon' => 'fas fa-briefcase', 'subtitle' => 'Filter matches by education and career'],
    'viewprofile.php'      => ['title' => 'Member Profile', 'icon' => 'fas fa-user-eye', 'subtitle' => 'View detailed information and compatibility'],
    'editprofile.php'      => ['title' => 'Update Profile', 'icon' => 'fas fa-user-edit', 'subtitle' => 'Keep your details fresh for better matches'],
    'jathagam.php'         => ['title' => 'My Jathagam', 'icon' => 'fas fa-star-of-david', 'subtitle' => 'Manage your horoscope and planetary details'],
    'setpreferences.php'    => ['title' => 'Partner Preferences', 'icon' => 'fas fa-sliders-h', 'subtitle' => 'Tell us what you are looking for in a partner'],
    'searchpreference.php' => ['title' => 'Matching Preferences', 'icon' => 'fas fa-heart', 'subtitle' => 'Discover profiles that fit your criteria'],
    'horoscopematch.php'   => ['title' => 'Horoscope Compatibility', 'icon' => 'fas fa-om', 'subtitle' => 'In-depth astronomical matching for a blissful union'],
    'changepwrd.php'       => ['title' => 'Security Settings', 'icon' => 'fas fa-key', 'subtitle' => 'Manage your account security and password'],
    'hideprofile.php'      => ['title' => 'Privacy Controls', 'icon' => 'fas fa-user-slash', 'subtitle' => 'Control your profile visibility on the platform'],
    'recentvisitors.php'   => ['title' => 'Recent Visitors', 'icon' => 'fas fa-history', 'subtitle' => 'People who viewed your profile recently'],
    'viewedprofile.php'    => ['title' => 'Profiles Viewed', 'icon' => 'fas fa-eye', 'subtitle' => 'A history of matches you have explored'],
    'favouriteprofile.php' => ['title' => 'Shortlisted Profiles', 'icon' => 'fas fa-heart', 'subtitle' => 'Matches you have saved for later'],
    'blockedmember.php'    => ['title' => 'Blocked Members', 'icon' => 'fas fa-user-lock', 'subtitle' => 'Manage accounts you have restricted'],
    'faq.php'              => ['title' => 'Frequently Asked Questions', 'icon' => 'fas fa-question-circle', 'subtitle' => 'Find answers to common questions about our platform and traditions'],
    'contact.php'          => ['title' => 'Contact Support', 'icon' => 'fas fa-headset', 'subtitle' => 'We are here to help you with your journey'],
    'myaccount.php'        => ['title' => 'My Account', 'icon' => 'fas fa-user-circle', 'subtitle' => 'Manage your activities and account settings'],
    'forgotpwd.php'        => ['title' => 'Recover Password', 'icon' => 'fas fa-unlock', 'subtitle' => 'Get back into your account securely'],
    'verify_otp.php'       => ['title' => 'Verification', 'icon' => 'fas fa-shield-alt', 'subtitle' => 'Secure your account with multi-factor authentication'],
    'reset_password.php'   => ['title' => 'Reset Password', 'icon' => 'fas fa-lock-open', 'subtitle' => 'Choose a new secure password for your account'],
    'orders.php'           => ['title' => 'My Orders', 'icon' => 'fas fa-shopping-bag', 'subtitle' => 'History of your membership and service purchases'],
    'payment.php'          => ['title' => 'Premium Plans', 'icon' => 'fas fa-crown', 'subtitle' => 'Upgrade your account to unlock exclusive matchmaking features'],
    'about.php'            => ['title' => 'About Us', 'icon' => 'fas fa-info-circle', 'subtitle' => 'Learn about our heritage and mission to serve the Iyer community'],
    'privacy.php'          => ['title' => 'Privacy Policy', 'icon' => 'fas fa-user-shield', 'subtitle' => 'How we protect your personal and horoscopic data'],
    'terms.php'            => ['title' => 'Terms & Conditions', 'icon' => 'fas fa-file-contract', 'subtitle' => 'The guidelines for using our trusted matchmaking platform'],
    'refund.php'           => ['title' => 'Refund Policy', 'icon' => 'fas fa-money-bill-wave', 'subtitle' => 'Information about cancellations and subscription refunds'],
    'disclaimer.php'       => ['title' => 'Disclaimer', 'icon' => 'fas fa-exclamation-triangle', 'subtitle' => 'Legal notices regarding the use of our services'],
    'sitemap.php'          => ['title' => 'Sitemap', 'icon' => 'fas fa-sitemap', 'subtitle' => 'Explore all the sections of our platform easily'],
    'community.php'        => ['title' => 'Our Community', 'icon' => 'fas fa-users', 'subtitle' => 'Resources and links for the Iyer community'],
    'useful.php'           => ['title' => 'Useful Links', 'icon' => 'fas fa-link', 'subtitle' => 'Handpicked resources and external services'],
    'devotional.php'       => ['title' => 'Devotional Songs', 'icon' => 'fas fa-music', 'subtitle' => 'A collection of traditional prayers and songs'],
    'history.php'          => ['title' => 'Iyer History', 'icon' => 'fas fa-monument', 'subtitle' => 'Exploring the rich heritage of the Iyer community'],
    'articles.php'         => ['title' => 'Community Articles', 'icon' => 'fas fa-newspaper', 'subtitle' => 'Interesting reads and cultural insights'],
    'recipes.php'          => ['title' => 'Traditional Recipes', 'icon' => 'fas fa-utensils', 'subtitle' => 'Discover the authentic taste of Iyer cuisine'],
    'success.php'          => ['title' => 'Success Stories', 'icon' => 'fas fa-rings-wedding', 'subtitle' => 'Real stories of couples who found love through us'],
    'fullsuccess.php'      => ['title' => 'Success Stories', 'icon' => 'fas fa-rings-wedding', 'subtitle' => 'Celebrating the unions we helped create'],
    'testimonial.php'      => ['title' => 'Testimonials', 'icon' => 'fas fa-comment-dots', 'subtitle' => 'Hear what our members have to say about us'],
    'fulltestimonial.php'  => ['title' => 'Member Testimonials', 'icon' => 'fas fa-quote-left', 'subtitle' => 'Trusted feedback from our global community'],
    'register.php'         => ['title' => 'Join Us Today', 'icon' => 'fas fa-user-plus', 'subtitle' => 'Register for free and begin your search for the perfect match'],
    'login.php'            => ['title' => 'Welcome Back', 'icon' => 'fas fa-sign-in-alt', 'subtitle' => 'Securely log in to access your matches and profile'],
    'advertise.php'        => ['title' => 'Advertise With Us', 'icon' => 'fas fa-ad', 'subtitle' => 'Promote your services to the Iyer community'],
    'profile.php'          => ['title' => 'User Profile', 'icon' => 'fas fa-user', 'subtitle' => 'Complete view of the member details'],
    'dashboard.php'        => ['title' => 'User Dashboard', 'icon' => 'fas fa-tachometer-alt', 'subtitle' => 'Quick overview of your matching activity and requests'],
    'connections.php'      => ['title' => 'My Connections', 'icon' => 'fas fa-link', 'subtitle' => 'Manage your sent and received interest requests'],
    'horoscope.php'        => ['title' => 'Horoscope Details', 'icon' => 'fas fa-star-and-crescent', 'subtitle' => 'Detailed astrological information for matching'],
];

$current_page = basename($_SERVER['PHP_SELF']);

// Only show breadcrumbs if NOT on home page
if ($current_page !== 'index.php' && isset($page_map[$current_page])):
    $page_info = $page_map[$current_page];
?>
<section class="page-hero">
    <div class="container">
        <h1><?php echo htmlspecialchars($page_info['title']); ?></h1>
        <p><?php echo htmlspecialchars($page_info['subtitle']); ?></p>
        
        <nav class="breadcrumb-nav">
            <a href="index.php"><i class="fas fa-home"></i> Home</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <span class="current">
                <i class="<?php echo $page_info['icon']; ?>"></i> 
                <?php echo htmlspecialchars($page_info['title']); ?>
            </span>
        </nav>
    </div>
</section>
<?php endif; ?>
