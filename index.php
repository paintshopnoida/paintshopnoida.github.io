<?php
require_once 'config.php';
$page_title = 'Home';
include 'includes/header.php';
?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text-content">
                    <div class="hero-badge">
                        <i class="fas fa-star"></i> #1 Trusted Paint Shop
                    </div>
                    <h1>Transform Your Space with <span>Premium Colors</span></h1>
                    <p class="hero-text">Welcome to <?php echo SITE_NAME; ?> - your one-stop destination for high-quality paints, primers, and coating solutions. We bring colors to life with trusted brands and expert guidance.</p>
                    <div class="hero-btns">
                        <a href="products.php" class="btn btn-primary">
                            <i class="fas fa-palette"></i> Browse Products
                        </a>
                        <a href="calculator.php" class="btn btn-secondary">
                            <i class="fas fa-calculator"></i> Paint Calculator
                        </a>
                    </div>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <span class="stat-number">25+</span>
                            <span class="stat-label">Years Experience</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">10K+</span>
                            <span class="stat-label">Happy Customers</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">500+</span>
                            <span class="stat-label">Color Options</span>
                        </div>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="https://images.unsplash.com/photo-1562259949-e8e7689d7828?w=600&h=500&fit=crop" alt="Paint Colors">
                    <div class="hero-color-swatches">
                        <div class="color-swatch" style="background: #2563eb;"></div>
                        <div class="color-swatch" style="background: #10b981;"></div>
                        <div class="color-swatch" style="background: #f97316;"></div>
                        <div class="color-swatch" style="background: #8b5cf6;"></div>
                        <div class="color-swatch" style="background: #ef4444;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section section-gray">
        <div class="container">
            <div class="section-header">
                <h2>Why Choose Us?</h2>
                <p>We provide the best quality paints with exceptional service and expert color consultation</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-medal"></i>
                    </div>
                    <h3>Premium Quality</h3>
                    <p>We stock only the finest quality paints from trusted international and local brands</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h3>Color Expertise</h3>
                    <p>Free color consultation to help you choose the perfect shades for your space</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h3>Best Prices</h3>
                    <p>Competitive pricing with regular discounts and offers on bulk purchases</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3>Fast Delivery</h3>
                    <p>Quick and reliable delivery service to your doorstep across the city</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Preview -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2>Our Product Categories</h2>
                <p>Explore our wide range of premium paints and coating solutions</p>
            </div>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1589939705384-5185137a7f0f?w=400&h=300&fit=crop" alt="Interior Paint">
                    </div>
                    <div class="product-info">
                        <span class="product-category">Interior</span>
                        <h3>Interior Wall Paints</h3>
                        <p class="product-price">Starting Rs. 1,500 <span>/4L</span></p>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop" alt="Exterior Paint">
                    </div>
                    <div class="product-info">
                        <span class="product-category">Exterior</span>
                        <h3>Weather Shield Paints</h3>
                        <p class="product-price">Starting Rs. 2,200 <span>/4L</span></p>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1562259949-e8e7689d7828?w=400&h=300&fit=crop" alt="Primer">
                    </div>
                    <div class="product-info">
                        <span class="product-category">Primer</span>
                        <h3>Premium Primers</h3>
                        <p class="product-price">Starting Rs. 800 <span>/4L</span></p>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1525909002-1b05e0c869d8?w=400&h=300&fit=crop" alt="Wood Paint">
                    </div>
                    <div class="product-info">
                        <span class="product-category">Wood Finish</span>
                        <h3>Wood & Metal Paints</h3>
                        <p class="product-price">Starting Rs. 1,800 <span>/1L</span></p>
                    </div>
                </div>
            </div>
            <div style="text-align: center; margin-top: 40px;">
                <a href="products.php" class="btn btn-primary">View All Products <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- Brands Section -->
    <section class="brands-section">
        <div class="container">
            <div class="brands-grid">
                <div class="brand-item">Berger</div>
                <div class="brand-item">Dulux</div>
                <div class="brand-item">Nippon</div>
                <div class="brand-item">Asian Paints</div>
                <div class="brand-item">Jotun</div>
                <div class="brand-item">Diamond</div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Ready to Transform Your Space?</h2>
            <p>Get expert color advice and the best quality paints at competitive prices</p>
            <div class="cta-btns">
                <a href="contact.php" class="btn btn-primary">Get Free Quote</a>
                <a href="https://wa.me/<?php echo SITE_WHATSAPP; ?>?text=Hello! I need help choosing paints." class="btn btn-secondary" target="_blank">
                    <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                </a>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
