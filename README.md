# GIS Persebaran Masjid Kecamatan Medan Marelan

Aplikasi web berbasis GIS (Geographic Information System) yang dirancang 
untuk memetakan dan menampilkan informasi persebaran masjid di Kecamatan 
Medan Marelan, Kota Medan, Sumatera Utara secara interaktif dan mudah 
diakses oleh seluruh masyarakat.

# Latar Belakang
Masyarakat yang kesulitan menemukan masjid terdekat di Kecamatan Medan 
Marelan beserta informasi fasilitasnya secara cepat dan akurat mendorong 
pembuatan aplikasi ini sebagai solusi nyata.

# Fitur Utama
1. 🗺️ Peta interaktif persebaran masjid berbasis OpenStreetMap
2. 🔎 Filter berdasarkan kelurahan dan fasilitas masjid
3. 📍 Pencarian masjid terdekat berbasis GPS
4. ℹ️ Detail informasi & fasilitas setiap masjid
5. 🧭 Navigasi ke masjid via Google Maps
6. 🔐 Panel admin untuk manajemen data masjid (CRUD)

## 🛠️ Teknologi
- **Backend:** PHP Laravel
- **Database:** PostgreSQL + PostGIS
- **Peta:** Leaflet.js + OpenStreetMap
- **Frontend:** Bootstrap 5 + JavaScript

## ⚙️ Cara Install
1. Clone repository
   git clone https://github.com/ayya20/gis_masjid_marelan.git
2. Install dependencies
   composer install
3. Copy file environment
   cp .env.example .env
4. Setting database PostgreSQL di `.env`
5. Jalankan migrasi
   php artisan migrate
6. Jalankan serve
   php artisan serve
