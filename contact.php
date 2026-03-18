<?php
require_once 'config.php';
$page_title = 'Contact Us';

// Form handling
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $service = $_POST['service'] ?? '';
    $message = trim($_POST['message'] ?? '');
    
    // Basic validation
    if (empty($name) || empty($email) || empty($phone) || empty($message)) {
        $error_message = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } else {
        // In a real application, you would:
        // 1. Save to database
        // 2. Send email notification
        // For now, we'll just show success message
        
        // Example: Send email (uncomment and configure for production)
        /*
        $to = SITE_EMAIL;
        $subject = "New Enquiry from " . SITE_NAME . " Website";
        $email_body = "Name: $name\nEmail: $email\nPhone: $phone\nService: $service\nMessage: $message";
        $headers = "From: $email";
        mail($to, $subject, $email_body, $headers);
        */
        
        $success_message = 'Thank you for your enquiry! We will contact you shortly.';
    }
}

$product_enquiry = isset($_GET['product']) ? $_GET['product'] : '';

include 'includes/header.php';
?>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <h1>Contact Us</h1>
            <p>Get in touch with us for enquiries, quotes, or any assistance</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section">
        <div class="container">
            <?php if ($success_message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
            <?php endif; ?>

            <div class="contact-grid">
                <!-- Contact Info -->
                <div class="contact-info-cards">
                    <div class="contact-card">
                        <div class="contact-card-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h4>Visit Our Shop</h4>
                            <p><?php echo SITE_ADDRESS; ?></p>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-card-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <h4>Call Us</h4>
                            <a href="tel:<?php echo SITE_PHONE; ?>"><?php echo SITE_PHONE; ?></a>
                            <p>Mon - Sat: 9:00 AM - 8:00 PM</p>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-card-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h4>Email Us</h4>
                            <a href="mailto:<?php echo SITE_EMAIL; ?>"><?php echo SITE_EMAIL; ?></a>
                            <p>We reply within 24 hours</p>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-card-icon" style="background: linear-gradient(135deg, #25d366, #128c7e);">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <div>
                            <h4>WhatsApp</h4>
                            <a href="https://wa.me/<?php echo SITE_WHATSAPP; ?>" target="_blank">Chat with us instantly</a>
                            <p>Quick response guaranteed</p>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="contact-form-box">
                    <h3>Send Us a Message</h3>
                    <form method="POST" action="" id="contact-form">
                        <div class="calculator-form">
                            <div class="form-group">
                                <label for="name">Your Name *</label>
                                <input type="text" id="name" name="name" placeholder="Enter your full name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" placeholder="Enter your email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="service">Service Required</label>
                                <select id="service" name="service">
                                    <option value="">Select a service</option>
                                    <option value="interior" <?php echo (isset($_POST['service']) && $_POST['service'] == 'interior') ? 'selected' : ''; ?>>Interior Painting</option>
                                    <option value="exterior" <?php echo (isset($_POST['service']) && $_POST['service'] == 'exterior') ? 'selected' : ''; ?>>Exterior Painting</option>
                                    <option value="consultation" <?php echo (isset($_POST['service']) && $_POST['service'] == 'consultation') ? 'selected' : ''; ?>>Color Consultation</option>
                                    <option value="bulk" <?php echo (isset($_POST['service']) && $_POST['service'] == 'bulk') ? 'selected' : ''; ?>>Bulk Order</option>
                                    <option value="other" <?php echo (isset($_POST['service']) && $_POST['service'] == 'other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            <div class="form-group full-width">
                                <label for="message">Your Message *</label>
                                <textarea id="message" name="message" rows="5" placeholder="Tell us about your requirements..." required><?php echo htmlspecialchars($_POST['message'] ?? ($product_enquiry ? "I'm interested in: $product_enquiry" : '')); ?></textarea>
                            </div>
                            <div class="form-group full-width">
                                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px;">
                                    <i class="fas fa-paper-plane"></i> Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Map Section -->
            <div class="map-section">
                <h3 style="text-align: center; margin-bottom: 30px; font-size: 28px;">Find Us on Map</h3>
                <div class="map-container">
                    <iframe src="<?php echo GOOGLE_MAPS_EMBED; ?>" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
