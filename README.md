# LimeRoad Clone — PHP Laravel + SQLite (WebView Mobile App & Hostinger Ready)

Complete 1:1 LimeRoad (`https://www.limeroad.com`) Social-Commerce Fashion & Lifestyle WebView Mobile Application built with **PHP 8.3 + Laravel + SQLite**.

---

## ✨ Included Features (A-to-Z LimeRoad UI/UX)

1. **Mobile WebView App Shell**:
   - Centered `440px` mobile app shell on desktop (with 1-click toggle to Full Responsive View) and 100% full-bleed native layout on mobile devices & Android/iOS WebView.
   - Sticky top LimeRoad stencil wordmark header (`LIMEROAD V-Mart`), hamburger navigation drawer, instant search bar, wishlist badge, and shopping bag badge.
2. **All 4 LimeRoad Segments & 24 Categories**:
   - **WOMEN**: Kurtas, Sarees, Dresses, Suit Sets, Tops & Tees, Jeans, Handbags, Footwear, Jewellery
   - **MEN**: T-Shirts, Casual Shirts, Men Jeans, Ethnic Kurtas, Trousers, Sneakers, Watches
   - **KIDS**: Girls Dresses, Boys Sets, Kids Ethnic, Kids Shoes
   - **HOME**: Bedsheets, Cushions, Wall Decor, Kitchen
3. **Circular Story Category Bubbles & Promotional Hero Slider**:
   - Gradient-ring circular category bubbles with offer badges (`HOT`, `70% OFF`, `BOGO`, `₹299`).
   - Auto-sliding promotional banners and live Flash Deal countdown timer + 1-tap copyable coupons (`LRNEW200`, `LIME100`, `BOGO20`, `FESTIVE300`).
4. **Signature LimeRoad "Scrapbook Looks" Magazine Collage Feed**:
   - Multi-product magazine outfit collages with price overlays, clickable mini product strips, curator profiles (`@priya_styles`, `@rohan_menswear`, etc.), live SQLite **Heart / Like** counter, **WhatsApp Share**, and 1-tap **"+ SHOP LOOK"** button.
   - **Interactive Scrapbook Studio (`+ Scrapbook`)**: Users can create and publish new Scrapbook Looks directly into the SQLite database and earn `+50 LR Credits`!
5. **Full Product Detail Sheet (PDP)**:
   - Interactive Size & Color selector pills, Pincode Delivery & COD checker, product specifications table, customer reviews (stored in SQLite), WhatsApp share, **+ ADD TO BAG**, and **⚡ BUY NOW**.
6. **Shopping Bag, Coupon Engine, 1-Step Checkout & Live Order Tracking**:
   - Full cart drawer with MRP discount + coupon discount calculator, Cash on Delivery (COD) / UPI / Card checkout stored in SQLite (`orders` & `order_items`), and **My Orders** tracking drawer.
7. **Admin Dashboard (`/admin`)**:
   - Add new products to SQLite and manage/update customer order statuses (`Confirmed`, `Packed`, `Shipped`, `Out for Delivery`, `Delivered`).

---

## 🚀 Run Locally

```bash
php artisan migrate:fresh --seed
php artisan serve
```
Open: `http://127.0.0.1:8000` (Storefront) or `http://127.0.0.1:8000/admin` (Admin Dashboard).

---

## 🌐 Step-by-Step: GitHub to Hostinger Git Deployment

1. **Push to GitHub**:
   ```bash
   git init
   git add .
   git commit -m "LimeRoad Laravel SQLite WebView App"
   git branch -M main
   git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO.git
   git push -u origin main
   ```
2. **Connect on Hostinger (hPanel)**:
   - Go to **Hostinger hPanel → Advanced → Git**.
   - Paste your GitHub repository URL and branch `main`, and click **Deploy**.
   - The root [`.htaccess`](.htaccess) automatically routes traffic to `public/`, and [`LimeRoadController.php`](app/Http/Controllers/LimeRoadController.php) automatically initializes, migrates, and seeds `database/database.sqlite` on the very first visit if the database is empty!
   - Optional: You can also run `./deploy.sh` via SSH on Hostinger.

---

## 📱 Convert to Android App (APK / AAB) & Upload to Google Play Store

### Option A: Ready-to-Build Android Studio Project (`android-webview-app/`)
1. Open the [`android-webview-app`](android-webview-app) folder details in **Android Studio**.
2. In [`MainActivity.kt`](android-webview-app/app/src/main/java/com/mdxfashion/limeroad/MainActivity.kt), set `LIVE_DOMAIN` to your live Hostinger URL (`https://yourdomain.com`).
3. Includes:
   - Pull-to-refresh (`SwipeRefreshLayout`) in LimeRoad pink (`#D3145A`)
   - Native WhatsApp (`whatsapp://`), phone (`tel:`), and UPI (`upi://`) intent handling
   - Hardware Back button integration with `window.handleAndroidBack()` so pressing Back closes open modals/drawers before navigating back
4. Go to **Build → Generate Signed Bundle / APK → Android App Bundle (.aab)** and upload to **Google Play Console**.

### Option B: 1-Click PWA-to-Play-Store (PWABuilder / Bubblewrap TWA)
- Because [`public/manifest.json`](public/manifest.json) and [`public/sw.js`](public/sw.js) are pre-configured, you can enter your live Hostinger URL on `https://www.pwabuilder.com` and download a signed Google Play Store `.aab` package in 60 seconds.
