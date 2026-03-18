<?php
require_once 'config.php';
$page_title = 'Products';
include 'includes/header.php';

// Product data
$products = [
    ['name' => 'Premium Silk Emulsion', 'category' => 'interior', 'price' => 2500, 'unit' => '4L', 'image' => 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?w=400&h=300&fit=crop'],
    ['name' => 'Royal Matt Finish', 'category' => 'interior', 'price' => 2200, 'unit' => '4L', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop'],
    ['name' => 'Velvet Touch', 'category' => 'interior', 'price' => 3000, 'unit' => '4L', 'image' => 'https://images.unsplash.com/photo-1562259949-e8e7689d7828?w=400&h=300&fit=crop'],
    ['name' => 'Weather Shield Pro', 'category' => 'exterior', 'price' => 3500, 'unit' => '4L', 'image' => 'https://images.unsplash.com/photo-1525909002-1b05e0c869d8?w=400&h=300&fit=crop'],
    ['name' => 'Apex Ultima', 'category' => 'exterior', 'price' => 4000, 'unit' => '4L', 'image' => 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?w=400&h=300&fit=crop'],
    ['name' => 'All Guard Exterior', 'category' => 'exterior', 'price' => 2800, 'unit' => '4L', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop'],
    ['name' => 'Interior Primer', 'category' => 'primer', 'price' => 900, 'unit' => '4L', 'image' => 'https://images.unsplash.com/photo-1562259949-e8e7689d7828?w=400&h=300&fit=crop'],
    ['name' => 'Exterior Primer', 'category' => 'primer', 'price' => 1100, 'unit' => '4L', 'image' => 'https://images.unsplash.com/photo-1525909002-1b05e0c869d8?w=400&h=300&fit=crop'],
    ['name' => 'Metal Primer', 'category' => 'primer', 'price' => 1500, 'unit' => '1L', 'image' => 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?w=400&h=300&fit=crop'],
    ['name' => 'Wood Polish', 'category' => 'wood', 'price' => 1800, 'unit' => '1L', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop'],
    ['name' => 'PU Wood Finish', 'category' => 'wood', 'price' => 2500, 'unit' => '1L', 'image' => 'https://images.unsplash.com/photo-1562259949-e8e7689d7828?w=400&h=300&fit=crop'],
    ['name' => 'Damp Proof Coat', 'category' => 'waterproof', 'price' => 3200, 'unit' => '4L', 'image' => 'https://images.unsplash.com/photo-1525909002-1b05e0c869d8?w=400&h=300&fit=crop'],
];

$current_category = isset($_GET['category']) ? $_GET['category'] : 'all';
?>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <h1>Our Products</h1>
            <p>Explore our complete range of premium quality paints and coatings</p>
        </div>
    </section>

    <!-- Products Section -->
    <section class="section">
        <div class="container">
            <!-- Filter Tabs -->
            <div class="filter-tabs">
                <button class="filter-tab <?php echo $current_category == 'all' ? 'active' : ''; ?>" data-category="all">All Products</button>
                <button class="filter-tab <?php echo $current_category == 'interior' ? 'active' : ''; ?>" data-category="interior">Interior</button>
                <button class="filter-tab <?php echo $current_category == 'exterior' ? 'active' : ''; ?>" data-category="exterior">Exterior</button>
                <button class="filter-tab <?php echo $current_category == 'primer' ? 'active' : ''; ?>" data-category="primer">Primers</button>
                <button class="filter-tab <?php echo $current_category == 'wood' ? 'active' : ''; ?>" data-category="wood">Wood Finish</button>
                <button class="filter-tab <?php echo $current_category == 'waterproof' ? 'active' : ''; ?>" data-category="waterproof">Waterproofing</button>
            </div>

            <!-- Products Grid -->
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                <div class="product-card" data-category="<?php echo $product['category']; ?>">
                    <div class="product-image">
                        <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                    </div>
                    <div class="product-info">
                        <span class="product-category"><?php echo ucfirst($product['category']); ?></span>
                        <h3><?php echo $product['name']; ?></h3>
                        <p class="product-price">Rs. <?php echo number_format($product['price']); ?> <span>/<?php echo $product['unit']; ?></span></p>
                        <a href="contact.php?product=<?php echo urlencode($product['name']); ?>" class="btn btn-primary" style="width: 100%; margin-top: 15px;">
                            <i class="fas fa-shopping-cart"></i> Enquire Now
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container">
            <h2>Need Help Choosing?</h2>
            <p>Our color experts are here to help you find the perfect paint for your project</p>
            <div class="cta-btns">
                <a href="contact.php" class="btn btn-primary">Contact Us</a>
                <a href="calculator.php" class="btn btn-secondary">Paint Calculator</a>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
