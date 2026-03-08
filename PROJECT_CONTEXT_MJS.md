# PROJECT CONTEXT MJS ERP

## 1. Nama Project
ERP MJS (Mitra Jantan Sentosa)

## 2. Jenis Project
Aplikasi ERP internal berbasis Laravel untuk mengelola kemitraan pejantan.

## 3. Tujuan Sistem
Sistem ini dibuat untuk membantu MJS mengelola seluruh proses kemitraan pejantan dari awal check-in, pembuatan kontrak, distribusi saprona, monitoring perkembangan ayam, kunjungan petugas lapangan, sampai penjualan livebird ke bakul dan evaluasi hasil akhir kontrak.

## 4. Entitas Bisnis Utama
- Asri Jaya: penyedia saprona
- MJS (Mitra Jantan Sentosa): inti / pengelola kemitraan
- Plasma: peternak mitra
- Petugas Lapangan MJS: karyawan yang mengontrol perkembangan ayam di kandang plasma
- Bakul: pembeli ayam livebird

## 5. Hubungan Bisnis
- Asri Jaya menyediakan saprona untuk operasional kemitraan
- MJS membuat dan mengelola kontrak kemitraan dengan plasma
- Plasma menjalankan pemeliharaan ayam
- Petugas lapangan MJS melakukan kontrol rutin dan membuat laporan kunjungan
- Hasil akhir ayam livebird dijual ke bakul

## 6. Alur Bisnis Utama
1. Plasma didaftarkan
2. Farm dan kandang plasma didaftarkan
3. Saat check-in ayam masuk, sistem membuat kontrak baru
4. Kontrak terkait dengan plasma, farm, kandang, dan periode
5. Saprona dicatat sesuai kebutuhan kontrak
6. Petugas lapangan melakukan kunjungan dan mencatat perkembangan ayam
7. Performa ayam dicatat dan dipantau
8. Ayam livebird dijual ke bakul
9. Sistem menghitung hasil kontrak, performa, dan komponen biaya

## 7. Aturan Penting
- Setiap check-in menghasilkan kontrak baru
- Semua data operasional harus melekat ke kontrak
- Semua perhitungan harus bisa ditelusuri dari input awal
- Standar performa dan insentif harus diterapkan sebagai rumus di sistem
- Sistem harus membedakan biaya versi inti dan biaya versi plasma

## 8. Istilah Penting
- Inti: pihak pengelola kemitraan, yaitu MJS
- Plasma: peternak mitra
- Saprona: sarana produksi yang disediakan oleh Asri Jaya
- Check-in: momen masuknya ayam dan dimulainya kontrak baru
- Kontrak: dokumen/periode kerja sama yang dibuat setiap check-in
- Livebird: ayam hidup yang dijual ke bakul
- OVK/kg: biaya obat, vitamin, dan kimia per kg livebird
- Operasional/kg: biaya ABK, gas, dan sekam per kg livebird
- HPP: biaya pakan
- BEP/kg: biaya total per kg livebird

## 9. Struktur Rumus Dasar
### HPP
HPP adalah biaya pakan, dihitung dari rata-rata harga pakan starter dan finisher lalu dikali FCR.

Rumus:
HPP = ((Harga Starter/kg + Harga Finisher/kg) / 2) × FCR

### DOC per kg
DOC per kg dihitung dari harga DOC per ekor dikali faktor 0,9.

Rumus:
DOC per kg = Harga DOC/ekor × 0,9

### BEP/kg
BEP total per kg livebird dihitung dari HPP ditambah DOC per kg, OVK per kg, dan Operasional per kg.

Rumus:
BEP/kg = HPP + (Harga DOC × 0,9) + OVK/kg + Operasional/kg

## 10. Perbedaan Biaya Inti dan Plasma
Sistem harus mampu menyimpan dan menghitung komponen biaya untuk dua sisi:
- harga/biaya yang didapat inti
- harga/biaya yang didapat plasma

Tujuannya agar sistem bisa menampilkan selisih HPP, selisih BEP, dan dasar perlindungan margin plasma.

## 11. Kontrak
Kontrak adalah inti dari transaksi bisnis di sistem ini.
Setiap kontrak minimal memiliki:
- nomor kontrak
- tanggal kontrak
- plasma
- farm
- kandang
- tanggal check-in
- populasi awal
- parameter biaya
- status kontrak

## 12. Kontrol Lapangan
Karyawan lapangan MJS melakukan kunjungan ke plasma untuk memeriksa perkembangan ayam.
Data kunjungan minimal berisi:
- tanggal kunjungan
- petugas
- kontrak
- kondisi ayam
- kondisi kandang
- catatan masalah
- tindak lanjut

## 13. Penjualan Livebird
Saat ayam siap dijual, hasil penjualan harus dicatat.
Data minimal:
- tanggal jual
- kontrak
- bakul
- jumlah ekor
- total berat
- rata-rata berat
- harga jual
- nilai total

## 14. Modul Awal yang Diprioritaskan
- Master Plasma
- Master Farm
- Master Kandang
- Master Petugas Lapangan
- Master Bakul
- Check-in
- Kontrak

## 15. Modul Lanjutan
- Saprona
- Kunjungan Lapangan
- Recording Performa
- Perhitungan BEP
- Penjualan Livebird
- Dashboard dan Laporan

## 16. Stack Teknologi
- Laravel
- Filament
- MySQL atau MariaDB
- Tailwind
- GitHub
- VS Code / Windsurf

## 17. Aturan Pengembangan
- Jangan buat logika bisnis berat di controller
- Gunakan service/action class untuk kalkulasi
- Semua rumus harus terdokumentasi
- Semua relasi model harus jelas
- Semua fitur baru harus mengikuti konteks bisnis MJS
- Semua halaman create, edit, view, delete harus modern, konsisten, dan mudah dipakai

## 18. Target V1
Versi awal difokuskan untuk pondasi data dan transaksi utama, bukan laporan kompleks.
Prioritas V1:
- master data
- check-in
- kontrak
- input biaya dasar
- pencatatan hasil penjualan livebird