<p align="center">
    <a href="https://github.com/UrRafiFirdaus" target="_blank"><img src="https://raw.githubusercontent.com/UrRafiFirdaus/hamidahlaundry/main/public/img/logo.png" width="120"></a>
</p>

## Tentang Aplikasi

Aplikasi Hamidah Laundry adalah aplikasi yang digunakan untuk mengelola transaksi pada sebuah laundry oleh admin kasir. Aplikasi ini dibuat menggunakan Laravel v10.\* dan minimal PHP 8.0 jadi apabila pada saat proses instalasi atau penggunaan terdapat error atau bug kemungkinan karena versi dari PHP yang tidak support.

### Beberapa Fitur yang tersedia:

- Manajemen Kategori Layanan Laundry
- Manajemen Data Customer
- Menambah Transaksi Laundry
- Manajemen Transaksi Laundry
  - Update Status Laundry
  - Update Transaksi bila ada perubahan
  - Menghapus Transaksi
  - Update Status Pembayaran NonTunai otomatis (Menggunakan Midtrans)
- Riwayat Transaksi
- Laporan Pendapatan atau Laba & Rugi
  - Bulanan
  - Harian
  - Custom Tanggal
- Manajemen User dan Profil
- Pengaturan Toko
  - Identitas
  - Upload Logo Perusahaan / Web
  - Setting Nomor CS WA / Nomor Perusahaan
- User (Administrator, Kasir)
- Grafik ChartJS pada Dashboard
- Manajemen Tampilan Website / Landing Page
- update / custom hero / banner website
- update layanan yang tersedia
- Landing page
- Cek Status Laundry
- Pembayaran NonTunai / Payment Gateway
- Daftar Layanan
- Chat Admin

## Instalasi

#### Via Git

```bash
git clone https://github.com/UrRafiFirdaus/hamidahlaundry.git
```

### Download ZIP

[Link](https://github.com/UrRafiFirdaus/hamidahlaundry/archive/refs/heads/main.zip)

### Setup Aplikasi


Copy file .env dari .env.example

```bash
cp .env.example .env
```

Konfigurasi file .env

```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=example_app
DB_USERNAME=root
DB_PASSWORD=
```

Opsional

```bash
APP_NAME=Laravel
APP_ENV=local
APP_KEY=base64:QGRW4K7UVzS2M5HE2ZCLlUuiCtOIzRSfb38iWApkphE=
APP_DEBUG=true
APP_URL=http://example-app.test
```

Opsional untuk menjalankan Payment Gateway dari Midtrans

```bash
MIDTRANS_MERCHANT_ID=
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false
```

Jalankan perintah

```bash
composer update
```

atau:

```bash
composer install
```

Generate key

```bash
php artisan key:generate
```

Migrate database

```bash
php artisan migrate
```

Seeder table User, Pengaturan

```bash
php artisan db:seed
```

Menjalankan aplikasi

```bash
php artisan serve
```
