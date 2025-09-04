# Product Availability Checker for WooCommerce

This plugin allows you to check if a product can be delivered to a certain ZIP code.  
It adds an **Availability** tab under **WooCommerce → Settings** so you can manage ZIP rules easily.  
On product pages, customers can enter their ZIP code to check availability. If the ZIP is unavailable, the **Add to Cart** button will be disabled. Optionally, the last checked ZIP status is displayed in the cart.

---

## Features
- Admin panel under **WooCommerce → Settings → Availability**
- Add, edit, delete ZIP rules
- Mark rules as **Available** or **Unavailable**
- Add optional custom messages per ZIP
- Frontend AJAX ZIP code check on product pages
- Disables **Add to Cart** button for unavailable ZIPs
- Shows last checked ZIP status in cart (optional)

---

## Installation
1. Download the plugin ZIP file.
2. Upload via **Plugins → Add New → Upload Plugin**, or unzip it into `wp-content/plugins/product-availability-checker/`.
3. Activate the plugin from your WordPress dashboard.
4. Make sure **WooCommerce** is active.

---

## How to Use
1. Go to **WooCommerce → Settings → Availability**.
2. Add rules for ZIP codes (like `90210`, `10001`), set status and optional message.
3. On a single product page, enter a ZIP code and click **Check Availability**.
4. If the ZIP is **Unavailable**, the **Add to Cart** button will be disabled until a ZIP marked as available is entered.

> Note: ZIP ranges are not supported yet.

---

## Data Storage
All rules are stored in a single WordPress option: `pac_zip_rules`.  
Example:

```php
array(
  '90210' => array(
    'status'  => 'available',
    'message' => 'Same-day delivery'
  ),
  '10001' => array(
    'status'  => 'unavailable',
    'message' => 'Out of service area'
  ),
);
# product-availability-checker
