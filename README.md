# material-manajement-2024-Rekayasa-Industri
Aplikasi ini dirancang untuk perusahaan rekayasa industri agar proses penyusunan kebutuhan proyek jadi cepat, akurat, dan terdokumentasi rapi.
# 📦 Industrial Project Management App – 2024

Aplikasi ini dirancang khusus untuk **perusahaan rekayasa industri** pada tahun 2024, membantu pengelolaan proyek, pemilihan barang, perhitungan harga, serta pencetakan laporan dalam format PDF.  
Dibangun menggunakan **PHP 8.3.9**, **Laravel 11**, dan **MySQL 8**.

---

## ✨ Fitur Utama

### 🔑 Multi User & Admin Management
- Role: **Admin**, **Project Manager**, **Staff**.
- Admin dapat mengatur user, hak akses, dan master data barang.

### 📦 Master Barang & Harga
- Simpan daftar barang lengkap: kategori (*Bulk Material*, *Tools*, dll), SKU, UoM, harga satuan, dan supplier.
- Data harga otomatis digunakan saat pembuatan proyek.

### 📄 Copy Project
- Duplikasi proyek beserta seluruh barang yang dipilih.
- Hemat waktu untuk proyek dengan kebutuhan serupa.

### 🛠️ Perakitan Kebutuhan Proyek
- Pilih barang → tentukan **Qty** → sistem menghitung total harga otomatis.
- Rangkuman lengkap: daftar barang, kategori, harga satuan, subtotal, **budgetary estimate**.

### 🖨️ Export PDF
- **Single PDF**: cetak satu proyek lengkap.
- **Multi PDF**: cetak beberapa proyek sekaligus dalam satu proses.
- Template profesional: logo perusahaan, nomor dokumen, tanda tangan, dan footer.

### 📜 Audit & Riwayat
- Simpan perubahan data penting (harga, qty, item).

---

## 🖥️ Spesifikasi Teknis
- **PHP**: 8.3.9  
- **Laravel**: 11  
- **MySQL**: 8.x  
- **Composer**: 2.x  
- **Node.js** (opsional untuk build frontend): 18+

---

## 🚀 Instalasi & Setup

2️⃣ Copy & Konfigurasi .env
# Linux / Mac

```bash
cp .env.example .env
# Windows PowerShell
copy .env.example .env
```

# Ubah konfigurasi database di .env:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=industrial_db
DB_USERNAME=your_mysql_user
DB_PASSWORD=your_mysql_password

3️⃣ Generate Key
```bash
php artisan key:generate
```

4️⃣ Migrasi Database
```bash
php artisan migrate
```

5️⃣ Seeder (Admin Awal)
```bash
php artisan db:seed --class=AdminSeeder
```

6️⃣ Storage Link
```bash
php artisan key:generate
```

7️⃣Jalankan Server
```bash
php artisan key:generate
```

## 📋 Alur Penggunaan
1. **Login** sebagai admin → atur user & master barang.  
2. **Buat Project** → pilih barang, masukkan Qty → total otomatis terhitung.  
3. **Copy Project** jika perlu membuat proyek serupa.  
4. **Cetak PDF**:
   - **Single PDF**: untuk satu proyek.
   - **Multi PDF**: untuk banyak proyek sekaligus.

---

## 📊 Diagram Alur Sistem
```mermaid
flowchart TD
    A[Login] --> B[Dashboard]
    B --> C[Buat Project]
    C --> D[Pilih Barang & Qty]
    D --> E[Hitung Harga & Budget]
    B --> F[Copy Project]
    E --> G[Export PDF Single]
    E --> H[Export PDF Multi]
    F --> E
    G --> I[Download PDF]
    H --> I
```