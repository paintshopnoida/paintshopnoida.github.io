=====================================
LAKHMI TRADERS - PHP PAINT SHOP WEBSITE
=====================================

Installation Instructions:
--------------------------

1. HOSTING REQUIREMENTS:
   - PHP 7.4 or higher
   - Apache/Nginx server
   - No database required (static website)

2. UPLOAD FILES:
   - Download/copy all files from this folder
   - Upload to your hosting via FTP or cPanel File Manager
   - Upload to public_html or www folder

3. CONFIGURE SETTINGS:
   Open config.php and update:
   - SITE_NAME: Your shop name
   - SITE_EMAIL: Your email address
   - SITE_PHONE: Your phone number
   - SITE_ADDRESS: Your shop address
   - SITE_WHATSAPP: Your WhatsApp number (without + or spaces)
   - GOOGLE_MAPS_EMBED: Your Google Maps embed URL

4. GOOGLE MAPS SETUP:
   - Go to Google Maps
   - Search your shop location
   - Click "Share" > "Embed a map"
   - Copy the iframe src URL
   - Paste in config.php GOOGLE_MAPS_EMBED

5. EMAIL SETUP (Optional):
   - Open contact.php
   - Uncomment the mail() code section
   - Configure your SMTP settings if needed

FILE STRUCTURE:
---------------
php-website/
├── index.php           (Home page)
├── products.php        (Products listing)
├── gallery.php         (Project gallery)
├── calculator.php      (Paint calculator)
├── about.php           (About us page)
├── contact.php         (Contact form)
├── config.php          (Site configuration)
├── includes/
│   ├── header.php      (Header template)
│   └── footer.php      (Footer template)
└── assets/
    ├── css/
    │   └── style.css   (All styles)
    └── js/
        └── main.js     (JavaScript)

CUSTOMIZATION:
--------------
1. COLORS: Edit assets/css/style.css
   - Change --primary for main color
   - Change --secondary for accent color

2. PRODUCTS: Edit products.php
   - Add/remove items in $products array
   - Update prices and categories

3. GALLERY: Edit gallery.php
   - Add/remove items in $gallery_items array
   - Replace image URLs with your own

4. CONTACT FORM:
   - Form submissions can be:
     a) Emailed (uncomment mail code)
     b) Saved to database (add MySQL code)

RECOMMENDED HOSTING:
--------------------
- Hostinger (budget friendly)
- GoDaddy
- Bluehost
- Namecheap
- Any cPanel hosting

SUPPORT:
--------
For any issues, make sure:
1. PHP version is 7.4+
2. All files uploaded correctly
3. File permissions are 644 (files) and 755 (folders)

=====================================
Copyright 2024 - Lakhmi Traders
=====================================
