<?php
require_once 'config.php';
$page_title = 'About Us';
include 'includes/header.php';
?>

    <!-- Page Hero -->
    <section class="about-hero">
        <div class="container">
            <h1>About <?php echo SITE_NAME; ?></h1>
            <p>Your trusted partner for premium quality paints since 1995</p>
        </div>
    </section>

    <!-- About Content -->
    <section class="section">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>Our Story</h2>
                    <p><?php echo SITE_NAME; ?> began as a small family-owned paint shop in 1995. What started as a humble store with just a few paint brands has now grown into one of the most trusted names in the paint industry.</p>
                    <p>For over 25 years, we have been serving homeowners, contractors, and businesses with premium quality paints, expert color consultation, and exceptional customer service. Our commitment to quality and customer satisfaction has earned us the trust of thousands of happy customers.</p>
                    <p>Today, we stock over 500+ color options from leading brands including Asian Paints, Berger, Dulux, Nippon, and Jotun. Our trained staff is always ready to help you choose the perfect colors and products for your project.</p>
                    
                    <div style="margin-top: 30px;">
                        <a href="contact.php" class="btn btn-primary">Contact Us</a>
                        <a href="products.php" class="btn btn-secondary" style="margin-left: 10px;">View Products</a>
                    </div>
                </div>
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=600&h=500&fit=crop" alt="About Us" style="border-radius: 12px; box-shadow: var(--shadow-xl);">
                </div>
            </div>

            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="number">25+</div>
                    <div class="label">Years of Experience</div>
                </div>
                <div class="stat-card">
                    <div class="number">10,000+</div>
                    <div class="label">Happy Customers</div>
                </div>
                <div class="stat-card">
                    <div class="number">500+</div>
                    <div class="label">Color Options</div>
                </div>
                <div class="stat-card">
                    <div class="number">50+</div>
                    <div class="label">Brand Partners</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="section section-gray">
        <div class="container">
            <div class="section-header">
                <h2>Our Values</h2>
                <p>The principles that guide everything we do</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Customer First</h3>
                    <p>Your satisfaction is our top priority. We go above and beyond to ensure you get exactly what you need.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3>Quality Products</h3>
                    <p>We only stock genuine, premium quality products from trusted brands that we stand behind.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>Honest Pricing</h3>
                    <p>Transparent and competitive pricing with no hidden charges. What you see is what you pay.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3>Expert Guidance</h3>
                    <p>Our experienced staff provides free color consultation and expert advice for your projects.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2>Meet Our Team</h2>
                <p>The passionate people behind <?php echo SITE_NAME; ?></p>
            </div>
            <div class="features-grid" style="grid-template-columns: repeat(3, 1fr);">
                <div class="feature-card">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=200&h=200&fit=crop" alt="Team Member" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 20px;">
                    <h3>Muhammad Ali</h3>
                    <p style="color: var(--primary); font-weight: 500; margin-bottom: 10px;">Founder & CEO</p>
                    <p>25+ years of experience in the paint industry. Passionate about colors and customer satisfaction.</p>
                </div>
                <div class="feature-card">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop" alt="Team Member" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 20px;">
                    <h3>Ahmed Hassan</h3>
                    <p style="color: var(--primary); font-weight: 500; margin-bottom: 10px;">Color Consultant</p>
                    <p>Expert in color theory and interior design. Helps customers find their perfect palette.</p>
                </div>
                <div class="feature-card">
                    <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=200&h=200&fit=crop" alt="Team Member" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 20px;">
                    <h3>Sara Khan</h3>
                    <p style="color: var(--primary); font-weight: 500; margin-bottom: 10px;">Customer Relations</p>
                    <p>Ensures every customer has a wonderful experience with personalized service.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container">
            <h2>Ready to Start Your Project?</h2>
            <p>Visit our shop or get in touch for expert advice and the best quality paints</p>
            <div class="cta-btns">
                <a href="contact.php" class="btn btn-primary">Contact Us</a>
                <a href="https://wa.me/<?php echo SITE_WHATSAPP; ?>" class="btn btn-secondary" target="_blank">
                    <i class="fab fa-whatsapp"></i> WhatsApp Us
                </a>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
