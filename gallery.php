<?php
require_once 'config.php';
$page_title = 'Gallery';
include 'includes/header.php';

$gallery_items = [
    ['image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=600&h=400&fit=crop', 'title' => 'Modern Living Room', 'description' => 'Premium silk finish with custom color mixing'],
    ['image' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=600&h=400&fit=crop', 'title' => 'Elegant Bedroom', 'description' => 'Soft pastel tones with velvet touch finish'],
    ['image' => 'https://images.unsplash.com/photo-1556909114-44e3e70034e2?w=600&h=400&fit=crop', 'title' => 'Office Space', 'description' => 'Professional matt finish for commercial spaces'],
    ['image' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=600&h=400&fit=crop', 'title' => 'Apartment Interior', 'description' => 'Complete home makeover with premium paints'],
    ['image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&h=400&fit=crop', 'title' => 'Exterior Painting', 'description' => 'Weather shield protection for 10+ years'],
    ['image' => 'https://images.unsplash.com/photo-1560185007-cde436f6a4d0?w=600&h=400&fit=crop', 'title' => 'Commercial Building', 'description' => 'Industrial grade exterior coating'],
    ['image' => 'https://images.unsplash.com/photo-1585412727339-54e4bae3bbf9?w=600&h=400&fit=crop', 'title' => 'Kitchen Renovation', 'description' => 'Washable and durable wall paint'],
    ['image' => 'https://images.unsplash.com/photo-1560184897-ae75f418493e?w=600&h=400&fit=crop', 'title' => 'Kids Room', 'description' => 'Non-toxic, child-safe paint finish'],
    ['image' => 'https://images.unsplash.com/photo-1565182999561-18d7dc61c393?w=600&h=400&fit=crop', 'title' => 'Restaurant Interior', 'description' => 'Custom brand colors with texture finish'],
];
?>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <h1>Our Gallery</h1>
            <p>View our completed projects and get inspired for your next painting project</p>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="section">
        <div class="container">
            <div class="gallery-grid">
                <?php foreach ($gallery_items as $item): ?>
                <div class="gallery-item" onclick="openLightbox('<?php echo $item['image']; ?>', '<?php echo $item['title']; ?>', '<?php echo $item['description']; ?>')">
                    <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['title']; ?>">
                    <div class="gallery-overlay">
                        <h4><?php echo $item['title']; ?></h4>
                        <p><?php echo $item['description']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container">
            <h2>Want Similar Results?</h2>
            <p>Let us help you achieve the perfect finish for your space</p>
            <div class="cta-btns">
                <a href="contact.php" class="btn btn-primary">Get Free Consultation</a>
                <a href="products.php" class="btn btn-secondary">Browse Products</a>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
