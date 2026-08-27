NAIK O - PHP Native Sederhana

CARA INSTALL:
1. Install XAMPP.
2. Start Apache dan MySQL.
3. Copy folder naik_o_php_native ke C:\xampp\htdocs\
4. Buka http://localhost/phpmyadmin
5. Import database.sql.
6. Buka http://localhost/naik_o_php_native/

LOGIN:
Email: driver@gmail.com
Password: 123456

Fitur:
- Login driver
- Dashboard dengan ringkasan statistik order
- Order tersedia
- Terima order
- Riwayat order
- Profil driver
- Navigasi antar 5 tampilan
- Logout

Teknologi:
PHP Native + MySQL + HTML + CSS

GOOGLE MAPS:
- Aktifkan Distance Matrix API pada Google Cloud dan buat API key.
- Tambahkan `SetEnv GOOGLE_MAPS_API_KEY "API_KEY_ANDA"` pada konfigurasi Apache, lalu restart Apache.
- Alternatifnya, set environment variable GOOGLE_MAPS_API_KEY pada Windows sebelum membuka aplikasi.
- Harga dihitung otomatis dari jarak: Rp5.000 + Rp3.000 per kilometer (dibulatkan ke atas).
