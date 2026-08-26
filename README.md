# Anisha Uniform Center — Website

Full website for **Anisha Uniform Center**: browse uniform designs, get AI-powered
design suggestions, place orders, and manage everything through an admin panel.

Built with plain PHP (PDO + MySQL) and Bootstrap — no Composer/framework needed,
so it runs directly on **XAMPP**, just like your QueueEase project.

---

## 1. Setup (XAMPP)

1. Copy the whole `anisha-uniform-center` folder into `C:\xampp\htdocs\` (Windows)
   or `/Applications/XAMPP/htdocs/` (Mac).
2. Start **Apache** and **MySQL** from the XAMPP control panel.
3. Open `http://localhost/phpmyadmin`, create nothing manually — instead:
   - Click **Import**, choose `database/schema.sql`, click **Go**.
   - This creates the `anisha_uniform_center` database with all tables,
     sample products, and a default admin account.
4. Open `http://localhost/anisha-uniform-center/generate_admin_password.php`
   in your browser. It will show you a SQL command — run that command in
   phpMyAdmin's SQL tab to set your real admin password (default script
   password is `admin123` — change the `$password` value in that file first
   if you want something else).
5. Delete `generate_admin_password.php` after use.
6. Visit `http://localhost/anisha-uniform-center/index.php` — the site is live.
7. Admin panel: `http://localhost/anisha-uniform-center/admin/login.php`
   (email: `admin@anishauniform.com`, password: whatever you set in step 4).

## 2. Enable the AI Design Assistant

1. Get an API key from https://console.anthropic.com/
2. Open `config/config.php`
3. Replace `YOUR_ANTHROPIC_API_KEY_HERE` with your real key.
4. That's it — the "AI Design Ideas" page (`ai-design.php`) will now generate
   real design suggestions and log them for the admin to review under
   **Admin → AI Design Requests**.

If you skip this step, the site still works fully — the AI page will just
show a friendly "not set up yet" message.

## 3. What's included (matches the phase plan)

- **Phase 1 — Foundation**: product catalog, categories, customer login/register
- **Phase 2 — Ordering**: cart, checkout (COD / bank transfer), order confirmation, order history
- **Phase 3 — AI Design Agent**: `ai-design.php`, calls Claude API, saves requests for admin review
- **Phase 4 — Admin Panel**: dashboard stats, product CRUD (with image upload), order management
- **Phase 5 — Delivery Management**: order status pipeline (pending → confirmed → stitching →
  out for delivery → delivered), rider name + delivery notes fields, customer-facing tracking
- **Phase 6 — Polish**: responsive Bootstrap UI, WhatsApp order button in the footer

## 4. Folder structure

```
anisha-uniform-center/
  config/config.php          - DB + site + AI API settings (EDIT THIS FIRST)
  database/schema.sql         - import this into phpMyAdmin
  includes/                   - shared header/footer/functions
  admin/                      - admin panel (login, dashboard, products, orders, AI requests)
  assets/css, assets/js       - styling and small scripts
  assets/images                - product images live here (also uploads/products/)
  index.php, catalog.php, product.php, cart.php, checkout.php, ...
```

## 5. Next steps you might want later

- Real payment gateway (JazzCash/Easypaisa) instead of COD-only
- SMS/WhatsApp order notifications (Twilio or a local gateway)
- AI-generated design **images** (not just text) — needs an image-generation API
- Reviews/ratings on products
- Multi-image gallery per product

## 6. Security notes before going live

- Change the default admin password immediately (step 4 above).
- Never commit `config/config.php` with your real API key to a public GitHub repo.
- Consider moving `config/config.php` outside the web root on a real server.
