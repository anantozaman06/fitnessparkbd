# EcomArt Laravel - সম্পূর্ণ ই-কমার্স সলিউশন ডকুমেন্টেশন

## 📋 প্রজেক্ট ওভারভিউ
এটি একটি আধুনিক, হাই-পারফরম্যান্স Laravel ভিত্তিক ই-কমার্স প্ল্যাটফর্ম যা WooCommerce এর বিকল্প হিসেবে ডিজাইন করা হয়েছে। এটি বিশেষভাবে বাংলাদেশি মার্কেটের জন্য অপ্টিমাইজ করা হয়েছে যেখানে স্থানীয় পেমেন্ট গেটওয়ে (bKash, Nagad), কুরিয়ার সিস্টেম (Steadfast), এবং অ্যাডভান্সড ফ্রড ডিটেকশন অন্তর্ভুক্ত রয়েছে।

## 🚀 মূল ফিচারসমূহ

### ১. পেমেন্ট সিস্টেম (Payment Gateway)
- **bKash Integration:** Sandbox এবং Live মোড সমর্থন। Tokenized পেমেন্ট এবং রিফান্ড সিস্টেম।
- **Nagad Integration:** সরাসরি API ইন্টিগ্রেশন।
- **Cash on Delivery (COD):** অর্ডার ভেরিফিকেশন সহ।
- **পেমেন্ট সিকিউরিটি:** SSL এবং এনক্রিপ্টেড ট্রানজেকশন লগ।

### ২. অর্ডার ম্যানেজমেন্ট ও সিকিউরিটি
- **Fraud Checker System:**
    - IP ব্ল্যাকলিস্ট চেক।
    - একাধিক অর্ডার থেকে একই আইপি/ডিভাইস।
    - সন্দেহজনক আচরণ (High value order from new user) ডিটেকশন।
    - অটোমেটিক অর্ডার হোল্ড বা ম্যানুয়াল রিভিউ।
- **Incompleted Order Detection:**
    - কার্টে পণ্য রেখে চলে যাওয়া ইউজারদের ট্র্যাকিং।
    - অটোমেটিক রিমাইন্ডার ইমেইল/SMS।
- **Order Verification:** OTP ভেরিফিকেশন বা ম্যানুয়াল কল ভেরিফিকেশন স্ট্যাটাস।

### ৩. কুরিয়ার ও লজিস্টিক্স
- **Steadfast Courier Integration:**
    - অর্ডার কনফার্ম হওয়ার সাথে সাথে কুরিয়ারে এন্ট্রি।
    - অটোমেটিক ডেলিভারি স্লিপ জেনারেশন।
    - রিয়েল-টাইম ট্র্যাকিং স্ট্যাটাস আপডেট (API Sync)।
    - কুরিয়ার চার্জ অটোমেটিক ক্যালকুলেশন (জেলা ভিত্তিক)।

### ৪. মার্কেটিং ও অ্যানালিটিক্স
- **Facebook Pixel & CAPI:**
    - ViewContent, AddToCart, InitiateCheckout, Purchase ইভেন্ট ট্র্যাকিং।
    - Server-side Conversion API (CAPI) ইমপ্লিমেন্টেশন।
- **WhatsApp Integration:**
    - প্রোডাক্ট পেজে "Order via WhatsApp" বাটন।
    - অর্ডার কনফার্মেশন মেসেজ অটোমেটিক পাঠানো।
- **Telegram Notification:**
    - নতুন অর্ডার আসলে অ্যাডমিন গ্রুপে নোটিফিকেশন।
    - লো-স্টক অ্যালার্ট।

### ৫. কাস্টমার ম্যানেজমেন্ট
- **Block Customer System:** ফ্রড বা সমস্যাজনক কাস্টমারদের ব্লক করা (Phone/IP)।
- **Phone Number Validation:** বাংলাদেশি ফরম্যাট (+880) ভ্যালিডেশন এবং OTP ভেরিফিকেশন।
- **Customer Dashboard:**
    - অর্ডার হিস্টোরি এবং স্ট্যাটাস ট্র্যাকিং।
    - প্রোফাইল এডিট এবং পাসওয়ার্ড পরিবর্তন।
    - রিটার্ন/রিফান্ড রিকোয়েস্ট।

### ৬. প্রোডাক্ট ও ইনভেন্টরি
- **Multi-category Management:** আনলিমিটেড সাব-ক্যাটাগরি।
- **Product Variants:** সাইজ, কালার, এবং অন্যান্য ভেরিয়েশন।
- **Stock Management:** অটোমেটিক স্টক আপডেট এবং লো-স্টক অ্যালার্ট।
- **Profit Analytics:** প্রতিটি প্রোডাক্টের ক্রয়মূল্য ও বিক্রয়মূল্য থেকে নিট লাভের রিপোর্ট।

### ৭. ইউজার ইন্টারফেস (UI/UX)
- **Green & Natural Theme:** প্রিমিয়াম ডিজাইন যা পরিবেশবান্ধব ভাব প্রকাশ করে।
- **Mobile Responsive:** ১০০% মোবাইল ফ্রেন্ডলি (Bootstrap 5/Tailwind)।
- **Elementor Friendly:** কাস্টম উইজেট এবং শর্টকোড যা পেজ বিল্ডারে এডিট করা যায়।
- **Speed Optimization:**
    - Image Lazy Loading।
    - Query Caching এবং Database Indexing।
    - Minified CSS/JS।

## 🛠 টেকনোলজি স্ট্যাক

- **Backend:** Laravel 10/11 (PHP 8.2+)
- **Database:** MySQL / MariaDB
- **Frontend:** Blade Templates, Tailwind CSS / Bootstrap 5, Alpine.js / jQuery
- **APIs:** bKash API, Nagad API, Steadfast Courier API, Facebook Graph API, Telegram Bot API
- **Server:** Nginx/Apache, Redis (Caching), Queue Worker (Horizon)

## 📂 ফাইল স্ট্রাকচার এবং ইমপ্লিমেন্টেশন ডিটেইলস

### মডেলসমূহ (Models)
1. `Product`: নাম, দাম, স্টক, ক্রয়মূল্য, ছবি, ক্যাটাগরি।
2. `Order`: কাস্টমার info, পেমেন্ট স্ট্যাটাস, কুরিয়ার ট্র্যাকিং ID, ফ্রড স্কোর।
3. `Customer`: ফোন, ঠিকানা, ব্লক স্ট্যাটাস, অর্ডার হিস্টোরি।
4. `PaymentTransaction`: পেমেন্ট গেটওয়ে রেসপন্স, ট্রানজেকশন ID।
5. `CourierLog`: Steadfast API রেসপন্স, ডেলিভারি স্ট্যাটাস।

### সার্ভিস ক্লাস (Services)
- `PaymentService.php`: bKash/Nagad পেমেন্ট প্রসেসিং হ্যান্ডেল করে।
- `FraudDetectionService.php`: অর্ডার প্লেসমেন্টের সময় রিস্ক অ্যানালাইসিস করে।
- `CourierService.php`: Steadfast API কল করে শিপিং লেবেল জেনারেট করে।
- `NotificationService.php`: Telegram, WhatsApp, এবং Email নোটিফিকেশন পাঠায়।

### কন্ট্রোলারসমূহ (Controllers)
- `HomeController`: হিরো সেকশন, ফিচার্ড প্রোডাক্ট, ক্যাটাগরি।
- `ProductController`: প্রোডাক্ট লিস্টিং, ডিটেইলস, রিভিউ।
- `CartController`: কার্ট ম্যানেজমেন্ট, কুপন কোড।
- `CheckoutController`: অর্ডার প্লেসমেন্ট, ভ্যালিডেশন, পেমেন্ট রিডাইরেক্ট।
- `Admin/DashboardController`: সেলস গ্রাফ, ফ্রড অ্যালার্ট, কুরিয়ার স্ট্যাটাস।
- `Admin/OrderController`: অর্ডার ভেরিফাই, কুরিয়ার এন্ট্রি, স্ট্যাটাস আপডেট।

## 🔐 সিকিউরিটি ফিচারস
- **CSRF Protection:** সকল ফর্মের জন্য।
- **XSS Protection:** ইউজার ইনপুট স্যানিটাইজেশন।
- **SQL Injection Prevention:** Eloquent ORM ব্যবহার।
- **Rate Limiting:** API এবং লগইন পেজে ব্রুট ফোর্স অ্যাটাক প্রতিরোধ।
- **Data Encryption:** সংবেদনশীল তথ্য (ফোন, ঠিকানা) এনক্রিপ্টেড।

## 📊 অ্যাডমিন প্যানেল ফিচারস
1. **ড্যাশবোর্ড:** আজকের সেল, মোট অর্ডার, pending অর্ডার, ফ্রড অ্যালার্ট।
2. **অর্ডার ম্যানেজমেন্ট:**
   - অর্ডার ভেরিফাই/বাতিল করা।
   - কুরিয়ারে পাঠানো (Steadfast Sync)।
   - প্রিন্ট ইনভয়েস এবং ডেলিভারি স্লিপ।
3. **প্রোডাক্ট ম্যানেজমেন্ট:**
   - প্রোডাক্ট যোগ/এডিট/ডিলিট।
   - বাল্ক আপলোড (CSV/Excel)।
   - ইমেজ ম্যানেজমেন্ট।
4. **কাস্টমার ম্যানেজমেন্ট:**
   - কাস্টমার লিস্ট।
   - ব্লক/আনব্লক বাটন।
   - অর্ডার হিস্টোরি ভিউ।
5. **রিপোর্ট এবং অ্যানালিটিক্স:**
   - দৈনিক/মাসিক লাভের রিপোর্ট।
   - সেরা বিক্রিত প্রোডাক্ট।
   - কাস্টমার রিটেনশন রেট।

## ⚙️ ইনস্টলেশন গাইড

1. **রিপোজিটরি ক্লোন করুন:**
   ```bash
   git clone https://github.com/anantozaman06/ecomart-laravel.git
   cd ecomart-laravel
   ```

2. **ডিপেন্ডেন্সি ইনস্টল করুন:**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **এনভিরনমেন্ট সেটআপ:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   `.env` ফাইলে ডেটাবেস এবং পেমেন্ট গেটওয়ে ক্রেডেনশিয়াল আপডেট করুন।

4. **ডেটাবেস মাইগ্রেশন:**
   ```bash
   php artisan migrate --seed
   ```

5. **সিম্বলিক লিংক (Images এর জন্য):**
   ```bash
   php artisan storage:link
   ```

6. **কিউ ওয়ার্কার চালু করুন (Notification এর জন্য):**
   ```bash
   php artisan queue:work
   ```

## 🌐 API এন্ডপয়েন্টসমূহ (Sample)
- `POST /api/payment/bkash/initiate` - bKash পেমেন্ট শুরু
- `POST /api/courier/steadfast/create` - কুরিয়ার এন্ট্রি
- `GET /api/analytics/profit` - লাভের রিপোর্ট
- `POST /api/webhook/facebook` - Facebook CAPI ইভেন্ট

## 📝 লাইসেন্স এবং কপিরাইট
এই প্রজেক্টটি সম্পূর্ণ কাস্টম ডেভেলপড। অন্য কোনো সাইটের কপি নয়। সকল কোড এবং ডিজাইন মূল।

---
**Developed by:** [Your Name/Agency]
**Contact:** [Your Contact Info]
