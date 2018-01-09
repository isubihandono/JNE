# JNE (PT Jala Niaga Elok)

Sistem Informasi Operasional Logistik Pengiriman (*Shipment Control*) & Manajemen Inventaris (*Stationery Inventory System*) berbasis PHP (CodeIgniter 3) dan MySQL.

![CodeIgniter](https://img.shields.io/badge/CODEIGNITER-3.X-EF4223?style=for-the-badge&logo=codeigniter&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.X-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MYSQL-5.7-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/BOOTSTRAP-3.X-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)
![jQuery](https://img.shields.io/badge/JQUERY-3.X-0769AD?style=for-the-badge&logo=jquery&logoColor=white)

> 📌 **Catatan Portofolio / Perjalanan Karir**: Aplikasi ini pernah dikembangkan dan digunakan secara langsung di **PT Jala Niaga Elok** sebagai bagian dari sistem operasional pengiriman logistik & manajemen inventaris perusahaan.

---

## 📁 Struktur Project & Modul

- **`shippment/`** - Modul Shipment Control & Trace Queue System (`dbshippmentctrl`)
  - **Trace Queue (`cstracequeue` & `oprtracequeue`)**: Antrean penelusuran status pengiriman untuk Customer Service & Operasional.
  - **Courier Performance (`vcourierperform`)**: Monitoring & analisa performa kurir/vendor.
  - **Location Performance (`viewlocperform`)**: Analisa performa pengiriman berdasarkan wilayah/lokasi.
  - **Transaction Monitoring (`viewtransmon`)**: Monitoring transaksi pengiriman paket.
  - **Master Courier Data (`dbmstcourier`)**: Manajemen data kurir internal & mitra.
- **`stinven/`** - Modul Stationery Inventory System (`dbstinven`)
  - **Purchase Request (`dbprinvh`, `dbprinvd`)**: Pengajuan pengadaan barang inventaris kantor.
  - **Vendor & Contact Management (`dbvendor`, `dbcontact`)**: Data vendor dan kontak penanggung jawab.
  - **Department & Location**: Pengelompokan inventaris berdasarkan departemen dan lokasi.
- **`crud_ci/`** - Modul Starter CRUD berbasis CodeIgniter 3.
- **`dbstinven.sql`** - Dump skema database dan data awal inventaris.

---

## 🚀 Fitur Utama

- **Multi-Level User Roles**: Hak akses berjenjang untuk Admin, Sysadmin, Manajemen, dan Operasional.
- **Real-Time Trace Queueing**: Tracking antrean komplain & inquiry status paket pengiriman.
- **Courier & Location Performance Metrics**: Dashboard analitis performa tim kurir dan area pengiriman.
- **Inventory & Purchase Order Workflow**: Manajemen pengadaan barang dari request hingga approval vendor.

---

## 👥 Hak Akses User (User Groups)

| Role Code | Group Name | Deskripsi |
| :--- | :--- | :--- |
| `ADMIN` | Administrator | Akses penuh manajemen sistem |
| `SYSADMIN` | System Administrator | Pengaturan konfigurasi & teknis |
| `MGT` | Management | Akses dashboard laporan & analisa performa |
| `OPR` | Operational | Akses harian operasional trace & inventaris |

---

## 🛠️ Tech Stack

- **Backend**: PHP (Framework CodeIgniter 3)
- **Database**: MySQL 5.7
- **Frontend**: HTML5, CSS3, JavaScript, jQuery, Bootstrap, DataTables
- **Architecture**: MVC (Model-View-Controller)

---

## ⚡ Cara Menjalankan Project (Setup Guide)

1. **Import Database**:
   - Buat database `dbstinven` dan import file `dbstinven.sql`.
   - Buat database `dbshippmentctrl` dan import file `shippment/database/dbcuctrl.sql`.
2. **Konfigurasi Database**:
   - Sesuaikan host, username, dan password database pada file konfigurasi `shippment/cuconfig.php` dan `stinven/mycnf.php`.
3. **Jalankan Web Server**:
   - Pindahkan proyek ke lingkungan server lokal (XAMPP / WAMP) atau jalankan melalui file `Serverstart.bat`.
