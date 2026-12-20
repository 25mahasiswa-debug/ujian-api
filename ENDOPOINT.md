# Daftar Endpoint - API Katering

Alamat dasar: `http://localhost/ujian-api/index.php`

Semua endpoint kecuali `login` dan `register` (pembuatan user pertama) membutuhkan login lebih dulu. Sesi disimpan lewat cookie. Body dikirim sebagai JSON.

## 1. Register
- **Metode dan alamat:** `POST /register`
- **Fungsi:** membuat user staf. Bebas jika belum ada user, selanjutnya harus login.
- **Contoh request:**
```json
{"username":"admin","password":"admin123"}
```
- **Contoh response (201):**
```json
{"pesan":"User dibuat"}
```

## 2. Login
- **Metode dan alamat:** `POST /login`
- **Fungsi:** masuk sebagai staf.
- **Contoh request:**
```json
{"username":"admin","password":"admin123"}
```
- **Contoh response (200):**
```json
{"pesan":"Login berhasil"}
```
- **Gagal (401):** `{"error":"Username atau password salah"}`

## 3. Daftar menu
- **Metode dan alamat:** `GET /menu`
- **Fungsi:** menampilkan menu yang aktif. Tambahkan `?semua=1` untuk menampilkan semua menu, termasuk yang nonaktif.
- **Contoh response (200):**
```json
[{"id":"1","nama":"Nasi Box Ayam Bakar","kategori":"Nasi Box","harga":"25000","alergi_kacang":"0","alergi_udang":"0","alergi_telur":"0","alergi_susu":"0","aktif":"1"}]
```

## 4. Tambah menu
- **Metode dan alamat:** `POST /menu`
- **Fungsi:** menambah menu baru beserta penanda alergen.
- **Contoh request:**
```json
{"nama":"Sate Ayam","kategori":"Lauk","harga":30000,"alergi_kacang":1}
```
- **Contoh response (201):**
```json
{"pesan":"Menu ditambahkan","id":5}
```

## 5. Ubah menu
- **Metode dan alamat:** `PUT /menu/{id}`
- **Fungsi:** mengubah data menu. Untuk menonaktifkan menu, kirim `aktif` bernilai 0. Menu nonaktif tidak bisa dipesan, tetapi pesanan lama tetap terbaca.
- **Contoh request:**
```json
{"aktif":0}
```
- **Contoh response (200):**
```json
{"pesan":"Menu diperbarui"}
```

## 6. Buat pesanan
- **Metode dan alamat:** `POST /pesanan`
- **Fungsi:** mencatat pesanan baru. Ditolak jika menu tidak ditemukan atau sudah tidak dijual.
- **Contoh request:**
```json
{"nama_pemesan":"Budi","no_hp":"08123456789","tanggal_acara":"2026-12-25","menu_id":1,"porsi":50,"alamat":"Jl. Mawar No. 5"}
```
- **Contoh response (201):**
```json
{"pesan":"Pesanan dibuat","id":1}
```
- **Gagal:** `{"error":"Menu sudah tidak dijual"}` (400)

## 7. Antrean dapur
- **Metode dan alamat:** `GET /antrean`
- **Fungsi:** menampilkan pesanan berstatus `baru` dan `dimasak`, diurutkan dari tanggal acara terdekat. Pesanan `dikirim` dan `batal` tidak ditampilkan.
- **Contoh response (200):**
```json
[{"id":"1","nama_pemesan":"Budi","no_hp":"08123456789","tanggal_acara":"2026-12-25","menu_id":"1","porsi":"50","alamat":"Jl. Mawar No. 5","status":"baru","nama_menu":"Nasi Box Ayam Bakar"}]
```

## 8. Ubah status pesanan
- **Metode dan alamat:** `PUT /pesanan/{id}/status`
- **Fungsi:** mengubah status. Nilai yang valid: `baru`, `dimasak`, `dikirim`, `batal`.
- **Contoh request:**
```json
{"status":"dikirim"}
```
- **Contoh response (200):**
```json
{"pesan":"Status diperbarui"}
```

## 9. Saran menu dengan AI
- **Metode dan alamat:** `POST /ai/saran-menu`
- **Fungsi:** pelanggan bercerita tentang acaranya, lalu AI menyarankan menu. Alergen (kacang, udang, telur, susu) yang disebut dalam cerita disaring lewat kode sebelum menu dikirim ke AI, jadi menu yang mengandung alergen itu tidak pernah disarankan. Hanya menu aktif yang dipakai. Petugas tetap memeriksa.
- **Contoh request:**
```json
{"cerita":"Acara arisan ibu-ibu di rumah, ada yang alergi udang"}
```
- **Contoh response (200):**
```json
{"alergi_terdeteksi":["udang"],"menu_aman":[{"id":"1","nama":"Nasi Box Ayam Bakar","kategori":"Nasi Box","harga":"25000"}],"saran":"Saya sarankan Nasi Box Ayam Bakar.","galat_ai":null,"catatan":"Petugas tetap memeriksa sebelum pesanan diproses"}
```

## Kode status umum
- 400: data tidak lengkap atau tidak valid
- 401: belum login
- 404: endpoint atau menu tidak ditemukan
- 500: kesalahan server