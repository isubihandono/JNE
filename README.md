# JNE (PT Jala Niaga Elok)

Sistem Informasi Operasional Logistik Pengiriman (*Shipment Control*) & Manajemen Inventaris (*Stationery Inventory System*) berbasis PHP (CodeIgniter 3) dan MySQL.

> 📌 **Catatan Portofolio / Perjalanan Karir**: Aplikasi ini pernah dikembangkan dan digunakan di **PT Jala Niaga Elok** sebagai bagian dari sistem operasional pengiriman logistik & manajemen inventaris perusahaan.

## 📁 Struktur Project & Modul

- **`shippment/`** - Modul Shipment Control & Trace Queue System (`dbshippmentctrl`)
  - Customer Service & Operational Trace Queue (`cstracequeue`, `oprtracequeue`)
  - Courier Performance Monitoring (`vcourierperform`)
  - Location Performance (`viewlocperform`)
  - Transaction Monitoring (`viewtransmon`)
  - Master Courier Data (`dbmstcourier`)
- **`stinven/`** - Modul Stationery Inventory System (`dbstinven`)
  - Purchase Request Management (`dbprinvh`, `dbprinvd`)
  - Vendor & Contact Management (`dbvendor`, `dbcontact`)
  - Department & Location Management
- **`crud_ci/`** - Starter CRUD CodeIgniter 3
- **`dbstinven.sql`** - Database dump schema & initial data

## 🛠️ Tech Stack

- **PHP**: CodeIgniter 3
- **Database**: MySQL 5.7
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap
