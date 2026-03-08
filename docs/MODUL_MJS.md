# MODUL MJS

## Nama Dokumen
Daftar Modul ERP MJS (Mitra Jantan Sentosa)

## Tujuan
Dokumen ini menjelaskan modul-modul utama yang akan dibangun dalam ERP MJS berbasis Laravel.

ERP ini digunakan untuk mengelola kemitraan pejantan dengan struktur:
- Asri Jaya sebagai penyedia saprona
- MJS sebagai inti / pengelola kemitraan
- Plasma sebagai peternak mitra
- Bakul sebagai pembeli livebird

Dokumen ini menjadi acuan untuk:
- penyusunan roadmap development
- pemetaan database
- pembuatan resource Filament
- pembagian prioritas versi awal
- penyusunan prompt kerja di VS Code / Windsurf

---

# 1. Prinsip Penyusunan Modul

Modul ERP MJS dibagi menjadi beberapa kelompok besar:

1. Modul master data
2. Modul transaksi inti
3. Modul operasional lapangan
4. Modul penjualan hasil
5. Modul perhitungan dan evaluasi
6. Modul laporan dan dashboard
7. Modul sistem dan administrasi

Prioritas development harus dimulai dari modul master dan transaksi inti terlebih dahulu.

---

# 2. Modul Master Data

## 2.1. Master Plasma
Digunakan untuk menyimpan data peternak mitra.

### Fungsi
- tambah plasma
- edit data plasma
- lihat detail plasma
- nonaktifkan plasma
- lihat riwayat kontrak plasma

### Data utama
- kode plasma
- nama plasma
- alamat
- nomor telepon
- wilayah
- status aktif
- keterangan

---

## 2.2. Master Farm
Digunakan untuk menyimpan data farm milik plasma.

### Fungsi
- tambah farm
- edit farm
- lihat detail farm
- kaitkan farm dengan plasma

### Data utama
- plasma
- nama farm
- alamat farm
- lokasi
- keterangan

---

## 2.3. Master Kandang
Digunakan untuk menyimpan data kandang per farm.

### Fungsi
- tambah kandang
- edit kandang
- lihat kapasitas kandang
- lihat status kandang

### Data utama
- farm
- nama kandang
- kode kandang
- kapasitas
- status aktif

---

## 2.4. Master Petugas Lapangan
Digunakan untuk menyimpan data karyawan MJS yang bertugas mengontrol perkembangan ayam.

### Fungsi
- tambah petugas
- edit petugas
- lihat wilayah tugas
- aktif/nonaktifkan petugas

### Data utama
- nama petugas
- nomor telepon
- wilayah tugas
- jabatan
- status aktif

---

## 2.5. Master Bakul
Digunakan untuk menyimpan data pembeli livebird.

### Fungsi
- tambah bakul
- edit bakul
- lihat histori pembelian
- kelompokkan bakul per wilayah

### Data utama
- nama bakul
- alamat
- nomor telepon
- wilayah
- status aktif

---

## 2.6. Master Saprona
Digunakan untuk menyimpan item saprona yang disediakan oleh Asri Jaya.

### Fungsi
- tambah item saprona
- edit item
- kelompokkan item
- tandai item aktif/nonaktif

### Data utama
- nama barang
- kategori
- satuan
- status aktif

---

# 3. Modul Transaksi Inti

## 3.1. Check-in
Setiap check-in ayam masuk harus menghasilkan kontrak baru.

### Fungsi
- input check-in
- pilih plasma
- pilih farm dan kandang
- isi populasi awal
- tentukan tanggal mulai
- simpan dasar kontrak

### Data utama
- tanggal check-in
- plasma
- farm
- kandang
- populasi awal
- keterangan

### Catatan
Setiap check-in harus terkait ke satu kontrak.

---

## 3.2. Kontrak
Modul inti utama ERP MJS.

### Fungsi
- buat kontrak baru
- kaitkan dengan check-in
- simpan parameter biaya
- simpan parameter harga
- lihat status kontrak
- tutup kontrak

### Data utama
- nomor kontrak
- tanggal kontrak
- check-in
- plasma
- farm
- kandang
- status kontrak
- parameter biaya inti
- parameter biaya plasma
- catatan

---

## 3.3. Parameter Biaya Kontrak
Digunakan untuk menyimpan komponen biaya yang akan dihitung oleh sistem.

### Fungsi
- input biaya sisi inti
- input biaya sisi plasma
- simpan nilai rumus dasar

### Data utama
- harga DOC
- harga starter
- harga finisher
- FCR
- OVK/kg
- operasional/kg
- faktor DOC

---

## 3.4. Distribusi Saprona
Digunakan untuk mencatat supply saprona dari Asri Jaya.

### Fungsi
- catat pengiriman saprona
- pilih kontrak
- pilih barang
- isi jumlah dan satuan
- lihat histori distribusi

### Data utama
- tanggal distribusi
- kontrak
- item saprona
- jumlah
- satuan
- harga
- keterangan

---

# 4. Modul Operasional Lapangan

## 4.1. Kunjungan Lapangan
Digunakan untuk mencatat aktivitas kontrol oleh petugas MJS.

### Fungsi
- input kunjungan
- pilih petugas
- pilih kontrak
- isi kondisi lapangan
- isi catatan
- simpan rekomendasi tindak lanjut

### Data utama
- tanggal kunjungan
- petugas
- kontrak
- kondisi ayam
- kondisi kandang
- catatan masalah
- tindak lanjut

---

## 4.2. Recording Performa
Digunakan untuk mencatat perkembangan ayam selama kontrak berjalan.

### Fungsi
- input data performa
- simpan data periodik
- lihat histori perkembangan

### Data utama
- tanggal recording
- kontrak
- populasi
- mortalitas
- bobot
- pakan
- catatan

---

# 5. Modul Penjualan Hasil

## 5.1. Penjualan Livebird
Digunakan untuk mencatat hasil akhir penjualan ayam hidup ke bakul.

### Fungsi
- input transaksi livebird
- pilih kontrak
- pilih bakul
- isi jumlah dan berat
- hitung nilai penjualan

### Data utama
- tanggal jual
- kontrak
- bakul
- jumlah ekor
- total berat
- rata-rata berat
- harga jual
- nilai total

---

## 5.2. Rekap Hasil Kontrak
Digunakan untuk melihat hasil akhir kontrak berdasarkan penjualan livebird dan komponen biaya.

### Fungsi
- lihat ringkasan hasil kontrak
- bandingkan biaya inti dan plasma
- tampilkan hasil akhir per kontrak

---

# 6. Modul Perhitungan dan Evaluasi

## 6.1. Kalkulasi HPP
Menghitung biaya pakan berdasarkan rumus MJS.

### Rumus
HPP = ((Harga Starter + Harga Finisher) / 2) × FCR

---

## 6.2. Kalkulasi BEP
Menghitung BEP dasar dan BEP total.

### Rumus
- BEP Dasar = HPP + (Harga DOC × 0,9)
- BEP Total = HPP + (Harga DOC × 0,9) + OVK/kg + Operasional/kg

---

## 6.3. Selisih Biaya Inti vs Plasma
Digunakan untuk melihat gap biaya.

### Output
- selisih HPP
- selisih BEP dasar
- selisih BEP total

---

## 6.4. Evaluasi Kontrak
Digunakan untuk melihat hasil akhir kontrak berdasarkan data biaya, performa, dan penjualan.

### Fungsi
- tampilkan ringkasan biaya
- tampilkan ringkasan hasil jual
- tampilkan posisi kontrak

---

# 7. Modul Dashboard dan Laporan

## 7.1. Dashboard Utama
Menampilkan ringkasan cepat untuk user internal.

### Isi dashboard
- jumlah plasma aktif
- jumlah kontrak aktif
- jumlah kunjungan hari ini
- jumlah kandang aktif
- nilai penjualan livebird
- ringkasan biaya

Filament memang mendukung dashboard berbasis widget, termasuk stats, chart, dan table widgets, jadi ini cocok untuk dashboard ERP internal seperti MJS. :contentReference[oaicite:1]{index=1}

---

## 7.2. Laporan Plasma
- daftar plasma
- histori kontrak
- performa plasma

## 7.3. Laporan Kontrak
- kontrak aktif
- kontrak selesai
- hasil per kontrak

## 7.4. Laporan Penjualan Livebird
- transaksi per bakul
- transaksi per periode
- total berat
- total nilai jual

## 7.5. Laporan Kunjungan Lapangan
- jumlah kunjungan
- histori kunjungan per petugas
- temuan lapangan

---

# 8. Modul Sistem dan Administrasi

## 8.1. Manajemen User
- admin
- supervisor
- petugas lapangan
- user manajemen

## 8.2. Role dan Permission
Akses user harus dibatasi sesuai fungsi kerja.

## 8.3. Audit Log
Mencatat perubahan data penting.

## 8.4. Pengaturan Sistem
- parameter default
- faktor rumus
- konfigurasi umum

---

# 9. Prioritas Pengembangan

## Prioritas V1
Bangun dulu pondasi utama:

1. Master Plasma
2. Master Farm
3. Master Kandang
4. Master Petugas Lapangan
5. Master Bakul
6. Check-in
7. Kontrak
8. Parameter Biaya Kontrak
9. Penjualan Livebird

## Prioritas V2
Setelah pondasi stabil:
1. Distribusi Saprona
2. Kunjungan Lapangan
3. Recording Performa
4. Dashboard
5. Laporan

## Prioritas V3
Setelah transaksi dasar matang:
1. evaluasi kontrak lanjutan
2. analisa biaya
3. otomatisasi laporan
4. penguatan audit dan approval

---

# 10. Catatan Implementasi untuk Laravel + Filament

Filament cocok untuk ERP internal karena menyediakan pola resource dengan pembagian form, table, schema, pages, dan widgets yang sudah rapi untuk aplikasi admin Laravel. Theme juga bisa dikustom lewat stylesheet sendiri bila nanti diperlukan. :contentReference[oaicite:2]{index=2}

Saran implementasi:
- setiap master data dibuat sebagai Filament Resource
- kontrak dibuat sebagai resource utama
- check-in bisa menjadi resource tersendiri atau terkait kontrak
- kalkulasi diletakkan di service class, bukan di resource
- dashboard dibangun dengan stats widget, chart widget, dan table widget

---

# 11. Kesimpulan
Struktur modul ERP MJS harus dibangun bertahap.

Fokus awal bukan laporan rumit, tetapi:
- master data yang benar
- transaksi inti yang rapi
- kontrak yang kuat
- dasar kalkulasi yang jelas
- penjualan livebird yang tercatat