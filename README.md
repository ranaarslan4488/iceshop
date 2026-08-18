# Ice Cream Shop - Laravel Website

A modern, fully dynamic ice cream shop website built with Laravel 12. Features a stunning 2026 UI with glassmorphism effects, gradient animations, and a complete admin panel for managing everything from the backend.

## Features

### Public Website
- **Home Page** - Hero section, specialties/categories, featured products, why choose us, CTA
- **Products Page** - Browse all products with category filter tabs
- **Product Detail** - Full product view with related products
- **Contact Page** - Contact form with honeypot spam protection

### Admin Panel (`/admin`)
- **Dashboard** - Stats overview (products, categories, messages), recent products
- **Products CRUD** - Create, edit, delete products with image upload
- **Categories CRUD** - Manage categories with icons, gradient colors, featured flags
- **Contact Messages** - View, read, delete customer messages with unread badge counter
- **Settings** - Fully dynamic site configuration:
  - Brand name, tagline, description
  - Logo & favicon upload
  - Contact info (phone, email, address)
  - Opening hours
  - Social media links (Facebook, Instagram, WhatsApp, TikTok)
  - Hero section content
  - About section content

### Technical Highlights
- 100% dynamic - zero hardcoded brand names, all content from admin settings
- Modern 2026 UI with glassmorphism, gradient orbs, scroll-reveal animations
- Responsive design (mobile, tablet, desktop)
- Dark/light adaptive header based on page hero background
- Session-based admin authentication with rate limiting
- Image upload with storage link for products, categories, logo, favicon
- Settings cached with auto-clear on update
- Honeypot spam protection on contact form
- Soft deletes on products

## Tech Stack

- **Backend:** Laravel 12 (PHP 8.2+)
- **Frontend:** Blade, Tailwind CSS v4, Alpine.js
- **Build:** Vite
- **Database:** MySQL / MariaDB

## Installation

### Requirements
- PHP 8.2+
- Composer
- MySQL / MariaDB
- Node.js (for development only)

### Setup

```bash
# Clone the repo
git clone https://github.com/ranaarslan4488/iceshop.git
cd iceshop

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Configure your database in .env
# DB_DATABASE=your_database
# DB_USERNAME=your_username
# DB_PASSWORD=your_password

# Generate app key
php artisan key:generate

# Run migrations and seed
php artisan migrate --seed

# Create storage symlink
php artisan storage:link
```

### Default Admin Login
- **Email:** admin@alphagelato.com
- **Password:** password

> Change these immediately after first login.

### Development

```bash
# Install Node dependencies
npm install

# Run dev server with hot reload
npm run dev

# Build for production
npm run build
```

## Deployment (Shared Hosting / Namecheap)

### File Structure on Server
```
/home/youruser/
├── iceshop/               <- Full Laravel project (outside public_html)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── vendor/
│   └── .env
└── public_html/           <- Domain root (only public files)
    ├── build/
    ├── storage -> symlink
    ├── .htaccess
    ├── index.php           <- Modified paths
    ├── favicon.ico
    └── robots.txt
```

### Steps

1. Upload project to `/home/youruser/iceshop/`
2. Copy `public/` contents to `public_html/`
3. Edit `public_html/index.php`:
   ```php
   require __DIR__.'/../iceshop/vendor/autoload.php';
   $app = require_once __DIR__.'/../iceshop/bootstrap/app.php';
   ```
4. Create `.env` with production settings (`APP_DEBUG=false`)
5. Run via SSH:
   ```bash
   cd /home/youruser/iceshop
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   chmod -R 775 storage bootstrap/cache
   ```
6. Fix storage symlink if needed:
   ```bash
   ln -s /home/youruser/iceshop/storage/app/public /home/youruser/public_html/storage
   ```

## Project Structure

```
app/
├── Http/Controllers/
│   ├── Admin/              # Admin controllers (Auth, Dashboard, Products, Categories, Settings, Messages)
│   ├── HomeController.php
│   ├── ProductController.php
│   └── ContactController.php
├── Models/                 # Product, Category, ContactMessage, Setting, User
├── Middleware/              # AdminMiddleware
└── Providers/              # SettingsServiceProvider (global settings sharing)

resources/views/
├── layouts/                # app.blade.php (public), admin.blade.php
├── public/                 # home, products, product-detail, contact
└── admin/                  # dashboard, login, products/, categories/, messages/, settings
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

Developed by [ClickPayShop](mailto:info@clickpayshop.com)
