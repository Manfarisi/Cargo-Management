# 🚢 Cargo Management System

A full-stack web-based Cargo Management System for domestic sea freight logistics, 
built with Laravel and Filament Admin Panel.

## 🌟 Features

- 📊 **Dashboard** - Real-time statistics and shipment analytics chart
- 👥 **Customer Management** - Full CRUD for customer data
- 🗺️ **Route Management** - Manage shipping routes with pricing
- 📦 **Shipment Management** - Complete shipment tracking with auto-generated tracking codes
- 🚢 **Ship Management** - Manage vessel fleet with status monitoring
- 📋 **Shipment Items** - Detailed cargo item tracking per shipment
- 📤 **Export Excel** - Export shipment reports to Excel
- 🔍 **Search & Filter** - Advanced filtering by status, vessel, and route
- 🌐 **Public Tracking Page** - Customers can track shipments via tracking code

## ⚡ Smart Automation

- ✅ Auto-generated unique tracking codes
- ✅ Auto-calculated arrival date based on route duration
- ✅ Auto-calculated total weight from all cargo items
- ✅ Auto-calculated total price from quantity × price per item
- ✅ Auto-filled staff input from logged-in user

## 🛠️ Tech Stack

| Technology | Usage |
|---|---|
| Laravel 11 | Backend Framework |
| Filament v5 | Admin Panel |
| MySQL | Database |
| PHP 8.2 | Server Language |
| Blade Template | Frontend View |
| Tailwind CSS | Styling |
| Maatwebsite Excel | Export Excel |

## 📸 Screenshots

### 🏠 Dashboard
<img width="1366" height="619" alt="Screenshot (926)" src="https://github.com/user-attachments/assets/290ae566-7575-48a9-938f-a17bdf89086c" />
> Main dashboard showing real-time statistics including total shipments, 
> active vessels, registered customers, available routes, 
> and a monthly shipment trend chart.

### 👥 Customers
<img width="1366" height="613" alt="Screenshot (927)" src="https://github.com/user-attachments/assets/87725b91-e57a-470c-ab19-d7d916b709ba" />
> Customer management page with full CRUD operations. 
> Displays customer name, phone number, email, and address. 
> Supports search functionality.

### 🗺️ Routes
<img width="1366" height="633" alt="Screenshot (928)" src="https://github.com/user-attachments/assets/f470c51b-13d9-43a4-88a0-13ae767f2ee2" />
> Shipping route management showing origin port, destination port, 
> estimated travel days, and base pricing for each route.

### 📦 Shipment Items
<img width="1366" height="617" alt="Screenshot (929)" src="https://github.com/user-attachments/assets/2d09e218-d45e-47ad-a168-a6a939bcee0e" />
> Detailed cargo items per shipment, showing tracking code, 
> item name, weight, quantity, and price per item.

### 🚢 Shipments
<img width="1366" height="621" alt="Screenshot (930)" src="https://github.com/user-attachments/assets/25181055-d09e-434c-99bb-13264778c77e" />
> Main shipment management page with complete tracking information. 
> Features status badges (pending, loading, sailing, arrived, delivered), 
> Export Excel button, and advanced filtering options.

### ⚓ Ships
<img width="1366" height="621" alt="Screenshot (931)" src="https://github.com/user-attachments/assets/afdb812e-3548-44dd-9385-07f1b53756e2" />
> Vessel fleet management showing ship name, capacity in tons, 
> and operational status (active/maintenance/inactive) with color-coded badges.

## ⚙️ Installation

### Requirements
- PHP >= 8.2
- Composer
- MySQL
- XAMPP / Laravel Herd

### Steps

**1. Clone repository**
**2. Install dependencies**
**3. Copy environment file**
**4. Generate application key**
**5. Configure database in `.env`**
DB_DATABASE=cargo_db
DB_USERNAME=root
DB_PASSWORD=
**6. Run migration & seeder**
php artisan migrate
php artisan db:seed --class=DummyDataSeeder

**7. Create admin account**
php artisan make:filament-user

**8. Start development server**
php artisan serve

**9. Access admin panel**
http://localhost:8000/admin

**10. Access public tracking page**
http://localhost:8000/tracking

## 📁 Project Structure
app/
├── Filament/
│   ├── Resources/
│   │   ├── Customers/     # Customer CRUD
│   │   ├── Ships/         # Ship CRUD
│   │   ├── Routes/        # Route CRUD
│   │   ├── Shipments/     # Shipment CRUD
│   │   └── ShipmentItems/ # Shipment Items CRUD
│   └── Widgets/
│       ├── StatsOverview  # Dashboard statistics
│       └── ShipmentChart  # Monthly chart
├── Models/
│   ├── Customer.php
│   ├── Ship.php
│   ├── Route.php
│   ├── Shipment.php
│   └── ShipmentItem.php
└── Exports/
└── ShipmentExport.php # Excel export

## 👤 Developer

**Salman Al Farisi**
- 🐙 GitHub: [@Manfarisi](https://github.com/Manfarisi)
- 📧 Email: kingmansalman@gmail.com

## 📄 License

This project is open source and available under the 
[MIT License](LICENSE).
