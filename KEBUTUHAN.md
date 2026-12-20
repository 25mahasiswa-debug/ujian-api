# Daftar Kebutuhan - Aplikasi Admin Katering Peter

Latar belakang: Peter mencatat pesanan di papan, buku, dan chat sehingga sering kacau. Aplikasi ini mengumpulkan semuanya di satu tempat.

## Kebutuhan yang dibuat

1. **Menu**: dicatat nama, kategori, harga per porsi, dan penanda alergen (kacang, udang, telur, susu). Menu yang tidak dijual dinonaktifkan, bukan dihapus. Menu nonaktif tidak bisa dipesan lagi, tetapi pesanan lama tetap terbaca.
2. **Pesanan**: dicatat nama pemesan, nomor HP, tanggal acara, menu, jumlah porsi, dan alamat antar. Status pesanan: baru, dimasak, dikirim, batal.
3. **Antrean dapur**: pesanan diurutkan dari tanggal acara yang paling dekat. Pesanan berstatus dikirim atau batal tidak ditampilkan lagi.
4. **Fitur AI**: pelanggan bercerita tentang acaranya, lalu AI menyarankan menu. Jika pelanggan menyebut alergi, menu yang mengandung alergen itu tidak boleh disarankan. Hanya menu aktif yang disarankan. Petugas tetap memeriksa hasilnya.
5. **Login**: dipakai oleh 4 orang staf dengan nama pengguna dan kata sandi. Pelanggan tidak perlu login.

## Keputusan akhir

- **Antrean diurutkan berdasarkan tanggal acara terdekat**, bukan urutan pesanan masuk. Awalnya Peter menyebut urutan pesanan masuk, lalu mengoreksinya karena yang acaranya paling cepat harus dimasak lebih dulu.

## Tidak dibuat

- **Hitung gaji karyawan**: Peter menghitung gaji sendiri, jadi tidak perlu ada di aplikasi.
- **Posting foto masakan ke Instagram**: tidak termasuk kebutuhan aplikasi admin ini.
- **Riwayat pesanan pelanggan**: disebut sebagai kemungkinan nanti, tetapi bukan kebutuhan sekarang.