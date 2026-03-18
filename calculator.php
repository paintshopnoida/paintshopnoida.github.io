<?php
require_once 'config.php';
$page_title = 'Paint Calculator';
include 'includes/header.php';
?>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <h1>Paint Calculator</h1>
            <p>Calculate how much paint you need for your project</p>
        </div>
    </section>

    <!-- Calculator Section -->
    <section class="section">
        <div class="container">
            <div class="calculator-container">
                <div class="calculator-box">
                    <h3 style="text-align: center; margin-bottom: 30px; font-size: 24px;">Enter Room Dimensions</h3>
                    
                    <div class="calculator-form">
                        <div class="form-group">
                            <label for="room-length">Room Length (ft)</label>
                            <input type="number" id="room-length" placeholder="e.g., 15" min="0" step="0.5" onchange="calculatePaint()">
                        </div>
                        <div class="form-group">
                            <label for="room-width">Room Width (ft)</label>
                            <input type="number" id="room-width" placeholder="e.g., 12" min="0" step="0.5" onchange="calculatePaint()">
                        </div>
                        <div class="form-group">
                            <label for="room-height">Wall Height (ft)</label>
                            <input type="number" id="room-height" placeholder="e.g., 10" min="0" step="0.5" value="10" onchange="calculatePaint()">
                        </div>
                        <div class="form-group">
                            <label for="coats">Number of Coats</label>
                            <select id="coats" onchange="calculatePaint()">
                                <option value="1">1 Coat</option>
                                <option value="2" selected>2 Coats (Recommended)</option>
                                <option value="3">3 Coats</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="doors">Number of Doors</label>
                            <input type="number" id="doors" placeholder="e.g., 2" min="0" value="1" onchange="calculatePaint()">
                        </div>
                        <div class="form-group">
                            <label for="windows">Number of Windows</label>
                            <input type="number" id="windows" placeholder="e.g., 2" min="0" value="2" onchange="calculatePaint()">
                        </div>
                    </div>

                    <div class="calculator-result" id="paint-result">
                        <div class="result-title">Estimated Paint Required</div>
                        <div class="result-value">0 <span>Liters</span></div>
                        <div style="margin-top: 15px; font-size: 14px; opacity: 0.9;">
                            Enter dimensions above to calculate
                        </div>
                    </div>
                </div>

                <!-- Calculator Tips -->
                <div class="calculator-tips">
                    <h3 style="text-align: center; margin-bottom: 30px;">Painting Tips</h3>
                    <div class="tips-grid">
                        <div class="tip-card">
                            <h4><i class="fas fa-lightbulb" style="color: var(--secondary); margin-right: 8px;"></i>Surface Preparation</h4>
                            <p>Always clean and sand surfaces before painting. Fill any holes or cracks with putty for a smooth finish.</p>
                        </div>
                        <div class="tip-card">
                            <h4><i class="fas fa-paint-roller" style="color: var(--secondary); margin-right: 8px;"></i>Primer First</h4>
                            <p>Apply primer before painting, especially on new walls or when changing from dark to light colors.</p>
                        </div>
                        <div class="tip-card">
                            <h4><i class="fas fa-clock" style="color: var(--secondary); margin-right: 8px;"></i>Drying Time</h4>
                            <p>Allow each coat to dry completely (4-6 hours) before applying the next coat for best results.</p>
                        </div>
                        <div class="tip-card">
                            <h4><i class="fas fa-thermometer-half" style="color: var(--secondary); margin-right: 8px;"></i>Weather Conditions</h4>
                            <p>Paint in moderate weather. Avoid painting in extreme heat, cold, or high humidity.</p>
                        </div>
                        <div class="tip-card">
                            <h4><i class="fas fa-brush" style="color: var(--secondary); margin-right: 8px;"></i>Quality Tools</h4>
                            <p>Invest in quality brushes and rollers. Good tools make a noticeable difference in the final result.</p>
                        </div>
                        <div class="tip-card">
                            <h4><i class="fas fa-plus-circle" style="color: var(--secondary); margin-right: 8px;"></i>Buy Extra</h4>
                            <p>Always buy 10-15% extra paint for touch-ups and to account for wastage during application.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container">
            <h2>Need Help With Your Project?</h2>
            <p>Our experts can help you choose the right paint and calculate exact quantities</p>
            <div class="cta-btns">
                <a href="contact.php" class="btn btn-primary">Get Expert Help</a>
                <a href="products.php" class="btn btn-secondary">Browse Products</a>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
