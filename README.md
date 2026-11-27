# IanCris Electronics E-Commerce & Installation Management System

![IanCris Electronics Banner](uploads/images/Home%20-%20Herosection.png)

## System Overview

**IanCris Electronics** is a full-featured web-based E-Commerce, Product Showcase, and Installation Management System tailored for CCTV surveillance, structured cabling, networking, and IT security solutions in Cebu City, Philippines.

The platform connects residential, commercial, and enterprise clients with security hardware and professional installation services. Customers can explore an interactive product catalog, rotate 360° 3D product video demonstrations, view completed installation projects pinned across an interactive map of Cebu, and schedule installation orders online. Administrators manage inventory, customer accounts, installation schedules, and geolocated gallery showcases from a dedicated back-office dashboard.

---

## Main Benefits

- **Streamlined Consultation & Installation Booking:** Customers can browse equipment, add items to their cart, pin their exact installation coordinates on Google Maps, and submit orders for rapid technician scheduling.
- **Interactive Product & Project Discovery:** Combines a 360° rotatable 3D video showcase with an interactive Leaflet map gallery displaying real-world completed projects across Cebu.
- **Multi-Channel Authentication & Security:** Supports both email/password registration (with automated Firebase Email Verification) and one-click Google Sign-In powered by Firebase Authentication.
- **Real-Time Order & Schedule Tracking:** Customers can monitor their installation progress through a 4-stage visual timeline (*Order Placed → Admin Confirmation Call → Installation Scheduled → Completed*).
- **24/7 Automated Customer Assistance:** Built-in interactive AI Chatbot widget answers common inquiries regarding store hours, product categories, ordering steps, and contact details.
- **Centralized Administrative Control:** Provides administrators with real-time metrics, stock reduction on order placement, customer account management, and map-integrated installation scheduling.

---

## System Features

### Customer Portal
- **Dynamic Hero & Brand Showcase:** Responsive landing page and About Us section featuring company mission, animated statistics, and a client/partner logo carousel.
- **Product Catalog & Filtering:** Search products by keyword, filter by category (*CCTV Systems, Networking, Cables, Accessories, Tools*), and sort by date or name with multi-image modal previews and real-time stock badges.
- **Interactive 360° 3D Product Demos:** Drag-to-rotate 360° product video players for CCTV cameras, routers, NVR recorders, and structured cabling.
- **Geolocated Project Gallery:** Interactive Leaflet map centered on Cebu with custom pins, search-by-location filtering, and rich project popups.
- **Smart Shopping Cart & Location Pinning:** Persistent cart with flying-cart animations and an installation details modal where users pin their exact address on Google Maps.
- **Customer Dashboard:** Visual step-by-step installation tracker showing scheduled dates, times, ordered items, and admin notes.
- **Built-in Assistant Chatbot:** Instant quick-action replies for store hours, product browsing, ordering guide, and contact channels.

### Admin Panel
- **Executive Dashboard:** Overview cards for total products, verified/unverified users, total orders, and pending installation requests, plus recent user registration logs.
- **Inventory & Product Management:** Add and edit products with up to 4 images per product, category tags, stock counts, and active/inactive status toggles.
- **Order & Installation Scheduling:** Filterable order queue with customer map coordinates viewer, status workflow management (*Pending, Confirmed, Scheduled, Completed, Cancelled*), required installation date/time validation, and admin notes.
- **Project Gallery Management:** Upload completed installation photos with title, description, address, and interactive Google Maps coordinate pinning.
- **User Management:** View registered users, distinguish login methods (*Google OAuth vs. Email*), check verification status, and block/unblock user accounts.

---

## Technology Stack

| Layer | Technologies Used |
| :--- | :--- |
| **Backend** | PHP 8.x (Procedural & MySQLi Prepared Statements, Session Management, RESTful JSON endpoints) |
| **Database** | MySQL / MariaDB (`iancris_electronics` schema with automatic table provisioning) |
| **Frontend** | HTML5, Tailwind CSS (via CDN), Vanilla JavaScript (ES6+ Modules), Montserrat Google Font |
| **Authentication** | Firebase Authentication Web SDK v10.7.1 (Google Sign-In OAuth 2.0 & Email Link Verification) |
| **Maps & Geolocation** | Google Maps JavaScript API (Cart & Admin Pinning), Leaflet.js v1.9.4 + Stadia/OpenStreetMap Tiles (Project Gallery) |
| **Server Environment** | XAMPP / Apache + MySQL (Windows / Linux compatible) |

---

## Screenshots & Media

| Hero Banner | About Showcase |
| :---: | :---: |
| ![Home Hero](uploads/images/Home%20-%20Herosection.png) | ![About Hero](uploads/images/abouthero.png) |

| Installation Showcase 1 | Installation Showcase 2 |
| :---: | :---: |
| ![Installation 1](uploads/images/who1.jpg) | ![Installation 2](uploads/images/who2.jpg) |

---

## Installation and Configuration Instructions

### Prerequisites
- **XAMPP** (or WAMP/LAMP/MAMP) with **PHP 8.0+** and **MySQL 5.7+ / MariaDB 10.4+**
- **Git** installed on your machine
- A **Firebase Project** (with Authentication enabled for *Email/Password* and *Google* providers)
- A **Google Maps JavaScript API Key** (optional, for interactive map pinning in Cart and Admin)

### Step 1: Clone the Repository
Clone the project into your web server's document root (e.g., `C:\xampp\htdocs\`):

```bash
cd C:\xampp\htdocs
git clone https://github.com/itsnotlee12/iancris-electronics.git
cd iancris-electronics
```

### Step 2: Configure Local Environment & Credentials
Sensitive API keys and local database credentials are kept out of version control. Create your local configuration files from the provided templates:

1. **Create `config/config.local.php` from the example template:**
   ```bash
   cp config/config.example.php config/config.local.php
   ```
2. **Edit `config/config.local.php`** and provide your actual credentials:
   ```php
   return [
       'db' => [
           'host' => '127.0.0.1',
           'ports' => [3306, 3307, 33060],
           'username' => 'root',
           'password' => '',
           'database' => 'iancris_electronics',
       ],
       'firebase' => [
           'apiKey' => 'YOUR_FIREBASE_API_KEY',
           'authDomain' => 'your-project-id.firebaseapp.com',
           'projectId' => 'your-project-id',
           'storageBucket' => 'your-project-id.firebasestorage.app',
           'messagingSenderId' => 'YOUR_MESSAGING_SENDER_ID',
           'appId' => 'YOUR_FIREBASE_APP_ID',
           'measurementId' => 'G-XXXXXXXXXX',
       ],
       'google_maps_api_key' => 'YOUR_GOOGLE_MAPS_API_KEY',
       'google_client_id' => 'YOUR_GOOGLE_CLIENT_ID_HERE.apps.googleusercontent.com',
   ];
   ```

### Step 3: Configure Firebase Console
1. Open the [Firebase Console](https://console.firebase.google.com/) and select your project.
2. Navigate to **Authentication → Sign-in method** and enable **Email/Password** and **Google**.
3. Navigate to **Authentication → Settings → Authorized domains** and ensure `localhost` and `127.0.0.1` (plus your production domain) are listed.

---

## Database Setup Instructions

### Option A: Automatic Provisioning (Recommended)
1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Visit `http://localhost/iancris-electronics/index.php` in your browser.
3. `config/database.php` will automatically connect to MySQL (trying ports `3306`, `3307`, and `33060`), create the `iancris_electronics` database if it does not exist, provision all required tables (`users`, `products`, `orders`, `order_items`, `gallery`), and seed the default administrator account.

### Option B: Manual SQL Import via phpMyAdmin
1. Open **phpMyAdmin** at `http://localhost/phpmyadmin`.
2. Import [`database/mysql.sql`](database/mysql.sql) to create the `iancris_electronics` database, tables, indexes, and sample CCTV/networking product catalog.

### Default Administrator Credentials
- **Login URL:** `http://localhost/iancris-electronics/pages/login.php`
- **Admin Email:** `admin@iancris.com`
- **Default Password:** `admin123`

> **Security Note:** Please change the default administrator password immediately after your first login in a production environment.

---

## Project Structure

```text
iancris-electronics/
├── admin/                  # Admin dashboard, orders, products, gallery, and user management
├── api/                    # Authentication & token verification JSON endpoints
├── config/                 # Database connection & local configuration templates
├── database/               # MySQL database schema and seed script (mysql.sql)
├── includes/               # Reusable UI components (header, nav, footer, AI chatbot)
├── pages/                  # Customer-facing pages (products, 3d-videos, gallery, cart, auth)
├── uploads/                # Product images, gallery photos, 3D MP4 demos, and brand logos
├── .env.example            # Environment variable template
├── .gitignore              # Git exclusion rules
├── index.php               # Application landing page
└── logout.php              # Secure session termination page
```
