<?php
require_once __DIR__.'/inc/config.php';
require_once 'inc/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Find Your Perfect Iyer Match</h1>
        <p>Join thousands of Iyer families who have found their traditional perfect life partner through our trusted matchmaking platform.</p>
        <?php if (!isLoggedIn()): ?>
            <a href="register.php" class="btn btn-gold" style="font-size: 1.2rem; padding: 15px 40px; border-radius: 30px;">Register Free Now</a>
        <?php else: ?>
            <a href="search.php" class="btn btn-gold" style="font-size: 1.2rem; padding: 15px 40px; border-radius: 30px;">Search Matches</a>
        <?php endif; ?>
    </div>
</section>

<!-- Statistics Section -->
<section class="section-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Our Success by the Numbers</h2>
            <p class="text-muted">Trusted by Iyer families across the globe</p>
        </div>

    <div class="row mt-4 text-center">

        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h3 class="fw-bold" style="color: var(--primary); font-size: 2.5rem;">45,000+</h3>
                    <p class="card-text">Active Members</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h3 class="fw-bold" style="color: var(--primary); font-size: 2.5rem;">12,500+</h3>
                    <p class="card-text">Successful Matches</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h3 class="fw-bold" style="color: var(--primary); font-size: 2.5rem;">95%</h3>
                    <p class="card-text">Customer Satisfaction</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h3 class="fw-bold" style="color: var(--primary); font-size: 2.5rem;">18</h3>
                    <p class="card-text">Years of Service</p>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Features Section -->
<section class="section-primary">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Why Choose Iyer Matrimony?</h2>
            <p class="text-muted">What makes us the preferred choice for Iyer families</p>
        </div>
    <div class="grid-cards mt-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-users feature-icon"></i>
                <h3 class="card-title">100% Verified Profiles</h3>
                <p class="card-text">Every single profile on our platform is manually verified to ensure trust and authenticity.</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-om feature-icon"></i>
                <h3 class="card-title">Traditional Values</h3>
                <p class="card-text">Detailed horoscope matching including Rasi, Nakshatra, and Dosham specifications.</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-user-lock feature-icon"></i>
                <h3 class="card-title">Secure & Private</h3>
                <p class="card-text">Your personal data, photos, and contact information are kept strictly confidential.</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-search feature-icon"></i>
                <h3 class="card-title">Advanced Search</h3>
                <p class="card-text">Find matches using extensive filters including caste, education, profession, and more.</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-star feature-icon"></i>
                <h3 class="card-title">Expert Guidance</h3>
                <p class="card-text">Our matrimony consultants are available to guide you through every step of your journey.</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-mobile-alt feature-icon"></i>
                <h3 class="card-title">Mobile Friendly</h3>
                <p class="card-text">Access your matches anytime, anywhere with our fully optimized mobile application.</p>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="section-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">How It Works</h2>
            <p class="text-muted">Get matched in 4 simple steps</p>
        </div>
        <div class="row mt-4">
            <div class="col-md-3 text-center mb-4">
                <div style="background-color: var(--primary); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 20px;">1</div>
                <h4>Create Profile</h4>
                <p>Sign up and create your detailed profile with your preferences and horoscope details.</p>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div style="background-color: var(--primary); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 20px;">2</div>
                <h4>Get Verified</h4>
                <p>Our team verifies your details and documents to ensure profile authenticity.</p>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div style="background-color: var(--primary); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 20px;">3</div>
                <h4>Browse Matches</h4>
                <p>Search and connect with compatible matches based on your preferences.</p>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div style="background-color: var(--primary); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 20px;">4</div>
                <h4>Connect & Meet</h4>
                <p>Exchange contact details and arrange meetings in your own time.</p>
            </div>
        </div>
    </div>
</section>

<!-- Success Stories Section -->
<section class="section-primary">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Success Stories</h2>
            <p class="text-muted">Real stories from our happy couples</p>
        </div>
    <div class="grid-cards mt-4">
        <div class="card">
            <div class="card-body">
                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                    <div style="width: 50px; height: 50px; background-color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; margin-right: 15px;">RS</div>
                    <div>
                        <h5 style="margin: 0;">Ramesh & Sreeja</h5>
                        <small class="text-muted">Married Jan 2023</small>
                    </div>
                </div>
                <p class="card-text line-clamp-3">"We matched within just two months of registering. The detailed horoscope compatibility helped us understand each other better. Thank you for bringing us together!"</p>
                <i class="fas fa-star" style="color: gold;"></i>
                <i class="fas fa-star" style="color: gold;"></i>
                <i class="fas fa-star" style="color: gold;"></i>
                <i class="fas fa-star" style="color: gold;"></i>
                <i class="fas fa-star" style="color: gold;"></i>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                    <div style="width: 50px; height: 50px; background-color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; margin-right: 15px;">AV</div>
                    <div>
                        <h5 style="margin: 0;">Arun & Vindhya</h5>
                        <small class="text-muted">Married Jun 2023</small>
                    </div>
                </div>
                <p class="card-text line-clamp-3">"The verification process gave us confidence in the authenticity of profiles. We found our soulmate who shares our values and traditions."</p>
                <i class="fas fa-star" style="color: gold;"></i>
                <i class="fas fa-star" style="color: gold;"></i>
                <i class="fas fa-star" style="color: gold;"></i>
                <i class="fas fa-star" style="color: gold;"></i>
                <i class="fas fa-star" style="color: gold;"></i>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                    <div style="width: 50px; height: 50px; background-color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; margin-right: 15px;">KP</div>
                    <div>
                        <h5 style="margin: 0;">Kartik & Priya</h5>
                        <small class="text-muted">Married Oct 2023</small>
                    </div>
                </div>
                <p class="card-text line-clamp-3">"Excellent service from the team! They helped us at every step and even provided guidance on horoscope matching. Very satisfied with the platform."</p>
                <i class="fas fa-star" style="color: gold;"></i>
                <i class="fas fa-star" style="color: gold;"></i>
                <i class="fas fa-star" style="color: gold;"></i>
                <i class="fas fa-star" style="color: gold;"></i>
                <i class="fas fa-star" style="color: gold;"></i>
            </div>
        </div>
    </div>
</section>

<!-- Featured Profiles Section -->
<section class="section-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Recently Joined Members</h2>
            <p class="text-muted">Browse our latest profiles</p>
        </div>
        <div class="grid-cards mt-4">
            <div class="card">
                <div style="background-color: var(--primary); height: 180px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; border-radius: 8px 8px 0 0;">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Divya, 26</h5>
                    <p class="text-muted"><small>Software Engineer | Chennai</small></p>
                    <p class="card-text">Vaishya Iyer | 5'4" | Btech</p>
                    <small class="text-muted">Joined 2 days ago</small>
                </div>
            </div>
            <div class="card">
                <div style="background-color: var(--primary); height: 180px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; border-radius: 8px 8px 0 0;">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Anjali, 24</h5>
                    <p class="text-muted"><small>Doctor | Bangalore</small></p>
                    <p class="card-text">Vaishya Iyer | 5'5" | MBBS</p>
                    <small class="text-muted">Joined 5 days ago</small>
                </div>
            </div>
            <div class="card">
                <div style="background-color: var(--primary); height: 180px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; border-radius: 8px 8px 0 0;">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Swati, 25</h5>
                    <p class="text-muted"><small>CA | Hyderabad</small></p>
                    <p class="card-text">Vaishya Iyer | 5'6" | Bcom</p>
                    <small class="text-muted">Joined 1 week ago</small>
                </div>
            </div>
        </div>
        <div class="text-center mt-5">
            <a href="search.php" class="btn btn-gold">View All Profiles</a>
        </div>
    </div>
</section>

<!-- Trust & Safety Section -->
<section class="section-primary">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Your Safety is Our Priority</h2>
            <p class="text-muted">We maintain the highest standards of security and privacy to ensure a safe matchmaking experience.</p>
        </div>
    <div class="row g-4 mt-2">
        <div class="col-md-4">
            <div class="safety-card">
                <div class="safety-icon-wrapper">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h5>Profile Verification</h5>
                <p>Every profile undergoes a manual screening process to ensure authenticity and trust within our community.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="safety-card">
                <div class="safety-icon-wrapper">
                    <i class="fas fa-lock"></i>
                </div>
                <h5>Data Privacy</h5>
                <p>Your personal information is encrypted and never shared without your explicit consent. You have full control.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="safety-card">
                <div class="safety-icon-wrapper">
                    <i class="fas fa-check-double"></i>
                </div>
                <h5>Secure Communication</h5>
                <p>Communicate with other members through our secure messaging system without revealing your private contact details.</p>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section class="section-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Membership Plans</h2>
            <p class="text-muted">Choose the perfect plan for your matrimony journey</p>
        </div>
        <div class="row mt-4">
            <div class="col-md-4 mb-4">
                <div class="card" style="border-top: 4px solid var(--primary);">
                    <div class="card-body">
                        <h4 class="card-title">Basic</h4>
                        <h2 style="color: var(--primary); margin: 15px 0;"><span style="font-size: 1.5rem;">₹</span>999</h2>
                        <p class="text-muted">per month</p>
                        <ul style="list-style: none; padding: 0; margin: 20px 0;">
                            <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i>View 50 profiles</li>
                            <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i>Send 10 messages</li>
                            <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i>Express Interest</li>
                            <li><i class="fas fa-times" style="color: red; margin-right: 10px;"></i>Horoscope Matching</li>
                            <li><i class="fas fa-times" style="color: red; margin-right: 10px;"></i>Priority Support</li>
                        </ul>
                        <a href="register.php" class="btn btn-gold btn-block">Get Started</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card" style="border-top: 4px solid #28a745; box-shadow: 0 0 20px rgba(40, 167, 69, 0.1);">
                    <div class="card-body">
                        <span style="background-color: #28a745; color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem;">MOST POPULAR</span>
                        <h4 class="card-title" style="margin-top: 10px;">Premium</h4>
                        <h2 style="color: #28a745; margin: 15px 0;"><span style="font-size: 1.5rem;">₹</span>2,499</h2>
                        <p class="text-muted">per month</p>
                        <ul style="list-style: none; padding: 0; margin: 20px 0;">
                            <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i>View 500 profiles</li>
                            <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i>Unlimited messages</li>
                            <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i>Express Interest</li>
                            <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i>Horoscope Matching</li>
                            <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i>Priority Support</li>
                        </ul>
                        <a href="register.php" class="btn btn-gold btn-block">Get Started</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card" style="border-top: 4px solid var(--primary);">
                    <div class="card-body">
                        <h4 class="card-title">VIP</h4>
                        <h2 style="color: var(--primary); margin: 15px 0;"><span style="font-size: 1.5rem;">₹</span>4,999</h2>
                        <p class="text-muted">per month</p>
                        <ul style="list-style: none; padding: 0; margin: 20px 0;">
                            <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i>Unlimited profiles</li>
                            <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i>Unlimited messages</li>
                            <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i>Express Interest</li>
                            <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i>Horoscope Matching</li>
                            <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i>Dedicated Consultant</li>
                        </ul>
                        <a href="register.php" class="btn btn-gold btn-block">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="section-primary">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <p class="text-muted">Quick answers to common questions</p>
        </div>
    <?php
    $show_cta = false;
    require_once 'inc/faq_section.php';
    ?>
    <div class="text-center mt-4">
        <a href="faq.php" style="color: #8B0000; font-weight: 600;">
            View all FAQs <i class="fas fa-arrow-right" style="margin-left:4px;"></i>
        </a>
    </div>
</section>


<!-- Blog/Resources Section -->
<section class="section-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Latest Articles & Resources</h2>
            <p class="text-muted">Learn more about matrimony, traditions, and relationships</p>
        </div>
        <div class="grid-cards mt-4">
            <div class="card">
                <div style="background-color: var(--primary); height: 150px; border-radius: 8px 8px 0 0;"></div>
                <div class="card-body">
                    <h5 class="card-title">Understanding Kundli Matching</h5>
                    <p class="text-muted"><small>March 2, 2024</small></p>
                    <p class="card-text line-clamp-2">A comprehensive guide to horoscope matching and what it means for your relationship compatibility.</p>
                    <a href="#" class="btn btn-sm btn-outline-primary">Read More</a>
                </div>
            </div>
            <div class="card">
                <div style="background-color: var(--primary); height: 150px; border-radius: 8px 8px 0 0;"></div>
                <div class="card-body">
                    <h5 class="card-title">Iyer Traditions & Culture</h5>
                    <p class="text-muted"><small>February 28, 2024</small></p>
                    <p class="card-text line-clamp-2">Learn about the rich traditions and cultural values that define the Iyer community.</p>
                    <a href="#" class="btn btn-sm btn-outline-primary">Read More</a>
                </div>
            </div>
            <div class="card">
                <div style="background-color: var(--primary); height: 150px; border-radius: 8px 8px 0 0;"></div>
                <div class="card-body">
                    <h5 class="card-title">Tips for a Successful Marriage</h5>
                    <p class="text-muted"><small>February 20, 2024</small></p>
                    <p class="card-text line-clamp-2">Expert advice from relationship counselors on building a strong and lasting marriage.</p>
                    <a href="#" class="btn btn-sm btn-outline-primary">Read More</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section-primary" style="margin-top: 0;">
    <div class="container text-center">
        <h2 class="section-title">Begin Your Journey Today</h2>
        <p class="text-muted" style="font-size: 1.2rem; margin-top: 20px;">Take the first step towards a blessed union with your perfect match.</p>
        <div class="d-flex flex-column flex-md-row justify-content-center gap-3 mt-4">
            <?php if (!isLoggedIn()): ?>
                <a href="register.php" class="btn btn-gold">Register Free Now</a>
            <?php else: ?>
                <a href="search.php" class="btn btn-gold">Find Your Match</a>
            <?php endif; ?>
            <a href="about.php" class="btn btn-secondary px-4" style="border-color: white; color: white;">Learn More</a>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="section-white">
    <div class="container">
    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <div class="newsletter-card" style="padding: 40px 20px; border-radius: 20px; text-align: center; border: 1px solid rgba(139, 0, 0, 0.1); background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
                <h3>Get Tips & Updates</h3>
                <p class="text-muted mb-3">Subscribe to our newsletter for matrimony tips, success stories, and updates.</p>
                <form class="d-flex flex-column flex-md-row gap-3">
                    <input type="email" class="form-control" placeholder="Enter your email" required style="flex: 1;">
                    <button type="submit" class="btn btn-gold px-4">Subscribe</button>
                </form>
                <small class="text-muted mt-2">We respect your privacy. Unsubscribe at any time.</small>
            </div>
        </div>
    </div>
</section>

<?php require_once 'inc/footer.php'; ?>