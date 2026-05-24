# CRM Application — Technical Test

Aplikasi **Customer Relationship Management (CRM)** berbasis web untuk mengelola data prospek (*Leads*) dan transaksi penjualan (*Deals*), dilengkapi dengan sistem Role-Based Access Control (RBAC) dan dashboard visualisasi data interaktif.

Dibangun menggunakan:

- Laravel 11
- Tailwind CSS
- MySQL
- Chart.js

---

# 🚀 Fitur Utama

## Dashboard
- Total Deal
- Total Omzet
- Total Leads
- Grafik penjualan interaktif menggunakan Chart.js

---

## Manajemen Leads
- Tambah lead
- Edit lead
- Hapus lead
- Update status lead
- Sorting nama berdasarkan alfabet
- Import data lead menggunakan CSV
- Filter dan pencarian data

### Data Leads
- Nama leads
- Nomor WhatsApp
- Email
- Instansi / Pemda
- Domisili
- Kebutuhan
- Status lead
- Sumber lead

### Status Lead
- New
- Contacted
- Cold
- Potential
- Hot

---

## Klien Deal
- Pencatatan transaksi penjualan
- Filter transaksi:
  - Tanggal
  - Bulan
  - Tahun
- Sorting berdasarkan omzet tertinggi

### Data Deal
- Nama leads
- Produk
- Nominal omzet
- Metode pembayaran
- Jenis pembayaran
- Tanggal transaksi
- Nama sales

### Jenis Pembayaran
- Full Payment
- Termin

---

# 🔐 Role Based Access Control (RBAC)

## Superadmin
- Full Access (360 View)
- Melihat seluruh data semua divisi
- CRUD semua data

## Admin
- Tambah data
- Edit data
- Hapus data
- Mengelola leads & deals dalam divisi sendiri

## Agent
- Melihat data sesuai divisi
- Update status leads
- Tidak dapat menghapus data

---

# 🏢 Division Restriction

Aplikasi menerapkan pembatasan akses berdasarkan divisi.

Manager/Admin/Agent:
- Tidak dapat melihat data dari divisi lain
- Hanya Superadmin yang dapat mengakses seluruh data

---

# 📊 Dashboard Visualization

Dashboard menggunakan:

- HTML5 Canvas
- Chart.js

### Fitur Grafik
- Grafik omzet bulanan
- Data real-time dari database MySQL
- Visualisasi interaktif
- Format mata uang Rupiah otomatis

---

# 🛠️ Tech Stack

| Technology | Description |
|---|---|
| Laravel 11 | Backend Framework |
| Tailwind CSS | Frontend Styling |
| MySQL | Database |
| Chart.js | Data Visualization |
| Laravel Breeze | Authentication |

---

# 💻 Persyaratan Sistem

Pastikan environment lokal sudah terinstall:

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL / MariaDB

---

# ⚙️ Instalasi & Konfigurasi

## 1. Clone Repository

```bash
git clone <repository-url>
cd <repository-folder>
```

---

## 2. Install Dependency

```bash
composer install
npm install
```

---

## 3. Konfigurasi Environment

Copy file `.env`

```bash
cp .env.example .env
```

Lalu sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crm_app
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan database `crm_app` sudah dibuat terlebih dahulu.

---

## 4. Generate Application Key

```bash
php artisan key:generate
```

---

## 5. Migration & Seeder

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:
- Membuat seluruh tabel database
- Menjalankan seeder
- Mengisi data dummy otomatis

---

## 6. Build Frontend Assets

```bash
npm run build
```

Untuk development:

```bash
npm run dev
```

---

## 7. Menjalankan Aplikasi

```bash
php artisan serve
```

Aplikasi dapat diakses melalui:

```txt
http://127.0.0.1:8000
```

---

# 🔑 Akun Login Testing

## Superadmin

```txt
Email    : superadmin@crm.com
Password : password
```

---

## Admin

```txt
Email    : admin.marketing@crm.com
Password : password
```

---

## Agent

```txt
Email    : agent.marketing@crm.com
Password : password
```

---

# 🗄️ Struktur Database

## Tables
- divisions
- users
- leads
- deals

---

# 📁 Struktur Project

```txt
app/
 ├── Http/
 │    ├── Controllers/
 │    ├── Middleware/
 │    ├── Requests/
 │
 ├── Models/

database/
 ├── migrations/
 ├── seeders/
 ├── factories/

resources/
 ├── views/
```

---

# 👨‍💻 Developer

Maulana Akbar