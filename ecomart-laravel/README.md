# EcoMart - Complete E-Commerce System (Laravel)

A full-featured e-commerce platform built with Laravel, designed for the Bangladesh market with local payment gateways and courier integration.

## 🌟 Features

### Payment Integration
- ✅ **bKash Payment Gateway** - Full tokenized checkout integration
- ✅ **Nagad Payment Gateway** - Secure payment processing
- ✅ **Cash on Delivery (COD)** - Default payment option

### Order Management
- ✅ **Fraud Checker System** - Automatic order verification
- ✅ **Incompleted Order Detection** - Track abandoned carts
- ✅ **Order Status Tracking** - Real-time order updates
- ✅ **Profit Analytics** - Calculate product and order profits

### Courier Integration
- ✅ **Steadfast Courier API** - Automatic delivery entry
- ✅ **Tracking ID Generation** - Sync orders with courier
- ✅ **Delivery Status Updates** - Real-time tracking

### Marketing & Analytics
- ✅ **Facebook Pixel Ready** - Conversion tracking
- ✅ **Facebook Conversion API** - Server-side tracking
- ✅ **Product Analytics** - Sales and profit reports
- ✅ **Customer Analytics** - Purchase history and behavior

### Communication
- ✅ **Telegram Notifications** - Instant order alerts to admin
- ✅ **WhatsApp Integration** - Customer chat and order confirmations
- ✅ **SMS Notifications** - Order updates (configurable)

### Customer Features
- ✅ **Block Customer System** - Prevent fraudulent users
- ✅ **Phone Number Validation** - Bangladesh phone format
- ✅ **Customer Dashboard** - Order history and tracking
- ✅ **Order Tracking Page** - Public order status check

### UI/UX
- ✅ **Green & Natural Theme** - Premium eco-friendly design
- ✅ **Mobile Responsive** - 100% responsive on all devices
- ✅ **SEO Optimized** - Meta tags, structured data
- ✅ **Speed Optimized** - Fast loading times
- ✅ **Multi-category** - Nested category support
- ✅ **Featured Products** - Highlight special items
- ✅ **Discount System** - Percentage-based discounts

## 📁 Project Structure

```
ecomart-laravel/
├── app/
│   ├── Http/Controllers/
│   │   └── CheckoutController.php
│   ├── Models/
│   │   ├── Product.php
│   │   ├── Customer.php
│   │   ├── Order.php
│   │   └── Category.php
│   └── Services/
│       ├── BkashService.php
│       ├── NagadService.php
│       ├── SteadfastCourierService.php
│       └── NotificationService.php
├── database/migrations/
│   └── 2024_01_01_000001_create_ecommerce_tables.php
├── resources/views/
│   ├── home/
│   │   └── index.blade.php
│   ├── checkout/
│   ├── products/
│   └── layouts/
└── config/
```

## 🚀 Installation

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL 5.7+ or MariaDB
- Node.js & NPM (for assets)

### Steps

1. **Clone the repository**
```bash
cd /workspace/ecomart-laravel
```

2. **Install Laravel dependencies**
```bash
composer create-project laravel/laravel . --prefer-dist
```

3. **Copy environment file**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure database in .env**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecomart
DB_USERNAME=root
DB_PASSWORD=your_password
```

5. **Configure payment gateways in .env**
```env
# bKash
BKASH_BASE_URL=https://checkout.sandbox.bka.sh/v1.2.0-beta
BKASH_APP_KEY=your_app_key
BKASH_APP_SECRET=your_app_secret
BKASH_USERNAME=your_username
BKASH_PASSWORD=your_password

# Nagad
NAGAD_BASE_URL=https://api.sandbox.nagad.com.bd
NAGAD_MERCHANT_ID=your_merchant_id
NAGAD_MERCHANT_PASSWORD=your_password

# Steadfast Courier
STEADFAST_API_KEY=your_api_key
STEADFAST_API_SECRET=your_api_secret

# Telegram
TELEGRAM_BOT_TOKEN=your_bot_token
TELEGRAM_CHAT_ID=your_chat_id

# Facebook Pixel
FACEBOOK_PIXEL_ID=your_pixel_id
```

6. **Run migrations**
```bash
php artisan migrate
```

7. **Create storage links**
```bash
php artisan storage:link
```

8. **Start development server**
```bash
php artisan serve
```

Visit `http://localhost:8000`

## 🔧 Configuration

### bKash Sandbox
For testing, use bKash sandbox credentials from https://developer.bka.sh

### Nagad Sandbox
Get test credentials from Nagad merchant portal

### Steadfast Courier
Register at https://steadfastcourier.com for API access

### Telegram Bot
1. Create bot via @BotFather on Telegram
2. Get your chat ID using @userinfobot

## 📊 Database Schema

### Main Tables
- **categories** - Product categories with hierarchy
- **products** - Product catalog with pricing and stock
- **customers** - Customer information with fraud tracking
- **orders** - Order records with payment and courier info
- **order_items** - Order line items
- **incomplete_orders** - Abandoned cart tracking
- **blocked_phones** - Blocked customer numbers
- **analytics_cache** - Cached analytics data

## 🛡️ Security Features

- Phone number validation (Bangladesh format)
- Automatic fraud detection
- Customer blocking system
- Payment transaction verification
- SQL injection prevention (Eloquent ORM)
- CSRF protection
- XSS prevention

## 📱 Mobile Responsive

The frontend uses Tailwind CSS for fully responsive design:
- Mobile-first approach
- Touch-friendly buttons
- Optimized images
- Fast loading on mobile networks

## 🎨 Customization

### Theme Colors
Edit CSS variables in `resources/views/home/index.blade.php`:
```css
:root {
    --primary-green: #2E7D32;
    --light-green: #4CAF50;
    --dark-green: #1B5E20;
}
```

### WhatsApp Number
Update the floating button link:
```html
<a href="https://wa.me/8801XXXXXXXXX" ...>
```

### Facebook Pixel
Replace `YOUR_PIXEL_ID` in the head section

## 📈 Analytics

Track these metrics:
- Daily orders and revenue
- Profit margins per product
- Customer lifetime value
- Abandoned cart rate
- Payment method distribution
- Courier delivery success rate

## 🤝 Support

For issues or questions:
- Check Laravel documentation: https://laravel.com/docs
- bKash Developer: https://developer.bka.sh
- Nagad Developer: https://nagad.com.bd

## 📄 License

This project is proprietary software for EcoMart.

---

**Built with ❤️ for Bangladesh E-Commerce**
