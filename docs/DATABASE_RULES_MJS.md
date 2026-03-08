# DATABASE RULES MJS

## Nama Dokumen
Standar Database ERP MJS (Mitra Jantan Sentosa)

## Tujuan
Dokumen ini menjadi acuan perancangan database untuk ERP MJS agar:
- struktur tabel konsisten
- relasi antar data jelas
- rumus bisnis mudah diterapkan
- data mudah ditelusuri
- pengembangan Laravel lebih rapi
- AI coding assistant tidak salah membuat migration, model, dan relasi

---

# 1. Prinsip Umum Database

## 1.1. Database harus mengikuti proses bisnis
Struktur database tidak boleh dibuat hanya berdasarkan kemudahan coding.
Database harus mengikuti alur bisnis MJS:

- plasma didaftarkan
- farm didaftarkan
- kandang didaftarkan
- check-in terjadi
- kontrak dibuat
- parameter biaya kontrak disimpan
- kunjungan lapangan dicatat
- recording performa dicatat
- livebird dijual ke bakul
- hasil kontrak dievaluasi

## 1.2. Semua data penting harus punya relasi jelas
Data seperti kontrak, check-in, penjualan livebird, dan kunjungan lapangan tidak boleh berdiri sendiri tanpa hubungan ke entitas utama.

## 1.3. Simpan input mentah, jangan hanya hasil hitung
Database wajib menyimpan komponen input rumus, bukan hanya output.

Contoh:
harus simpan:
- harga_doc_per_ekor
- harga_starter_per_kg
- harga_finisher_per_kg
- fcr
- ovk_per_kg
- operasional_per_kg

jangan hanya simpan:
- hpp
- bep_total

## 1.4. Hasil hitung boleh disimpan, tetapi sumbernya harus tetap ada
Output seperti HPP dan BEP boleh disimpan untuk kecepatan baca atau histori,
tetapi input dasar tetap wajib ada.

## 1.5. Setiap data transaksi harus punya jejak waktu
Minimal:
- created_at
- updated_at

Untuk data penting, jika perlu tambahkan:
- created_by
- updated_by

---

# 2. Prinsip Penamaan

## 2.1. Nama tabel
Gunakan:
- huruf kecil
- snake_case
- bentuk jamak

Contoh:
- plasmas
- farms
- cages
- field_officers
- check_ins
- contracts
- contract_cost_parameters
- livebird_sales

## 2.2. Nama kolom
Gunakan:
- huruf kecil
- snake_case
- nama jelas
- jangan terlalu singkat

Contoh:
- plasma_id
- farm_id
- cage_id
- check_in_date
- contract_number
- harga_doc_per_ekor

Hindari nama seperti:
- hrg
- tgl
- nm
- ket2

## 2.3. Primary key
Gunakan `id` sebagai primary key standar.

## 2.4. Foreign key
Gunakan pola:
- plasma_id
- farm_id
- contract_id
- bakul_id

---

# 3. Struktur Entitas Utama

## 3.1. Master Data
Tabel master utama yang dibutuhkan:

- plasmas
- farms
- cages
- field_officers
- bakuls
- sapronas

## 3.2. Transaksi Utama
Tabel transaksi utama:

- check_ins
- contracts
- contract_cost_parameters
- saprona_distributions
- field_visits
- performance_records
- livebird_sales

## 3.3. Sistem dan pendukung
Tabel pendukung:

- users
- roles
- permissions
- audit_logs
- settings

---

# 4. Aturan Relasi Utama

## 4.1. Plasma
Satu plasma dapat memiliki banyak farm.

Relasi:
- plasma hasMany farms

## 4.2. Farm
Satu farm dimiliki satu plasma dan dapat memiliki banyak kandang.

Relasi:
- farm belongsTo plasma
- farm hasMany cages

## 4.3. Cages
Satu kandang dimiliki satu farm.

Relasi:
- cage belongsTo farm

## 4.4. Check-in
Satu check-in terkait ke:
- satu plasma
- satu farm
- satu kandang

Relasi:
- check_in belongsTo plasma
- check_in belongsTo farm
- check_in belongsTo cage

## 4.5. Contract
Setiap check-in menghasilkan satu kontrak baru.

Relasi:
- contract belongsTo check_in
- contract belongsTo plasma
- contract belongsTo farm
- contract belongsTo cage

## 4.6. Contract Cost Parameters
Setiap kontrak harus memiliki parameter biaya yang dapat dihitung.

Relasi:
- contract hasMany contract_cost_parameters

Catatan:
Data parameter harus bisa dibedakan untuk:
- inti
- plasma

## 4.7. Field Visit
Satu kunjungan lapangan terkait ke:
- satu petugas
- satu kontrak

Relasi:
- field_visit belongsTo field_officer
- field_visit belongsTo contract

## 4.8. Performance Record
Satu catatan performa terkait ke satu kontrak.

Relasi:
- performance_record belongsTo contract

## 4.9. Livebird Sale
Satu transaksi penjualan livebird terkait ke:
- satu kontrak
- satu bakul

Relasi:
- livebird_sale belongsTo contract
- livebird_sale belongsTo bakul

---

# 5. Aturan Data Kontrak

## 5.1. Kontrak adalah pusat transaksi
Semua data operasional utama harus bisa ditelusuri ke kontrak.

Minimal data berikut harus terhubung ke contract_id:
- parameter biaya
- distribusi saprona
- kunjungan lapangan
- recording performa
- penjualan livebird

## 5.2. Kontrak wajib menyimpan snapshot data penting
Karena data master bisa berubah, kontrak sebaiknya menyimpan snapshot penting seperti:
- nama plasma saat kontrak dibuat
- nama farm saat kontrak dibuat
- nama kandang saat kontrak dibuat

Minimal, sistem harus bisa menjaga histori agar laporan lama tidak berubah maknanya.

## 5.3. Nomor kontrak harus unik
Field `contract_number` wajib unik.

## 5.4. Status kontrak harus jelas
Gunakan status yang konsisten, misalnya:
- draft
- active
- closed
- canceled

---

# 6. Aturan Data Parameter Biaya

## 6.1. Parameter biaya harus dipisah dari kontrak utama
Jangan menumpuk semua komponen biaya langsung di tabel contracts jika datanya bisa berkembang.

Gunakan tabel khusus, misalnya:
- contract_cost_parameters

## 6.2. Parameter biaya wajib mendukung dua sisi
Setiap kontrak harus bisa menyimpan biaya untuk:
- inti
- plasma

Disarankan gunakan kolom:
- side_type

Nilai side_type:
- inti
- plasma

## 6.3. Input dasar yang wajib ada
Minimal kolom:

- contract_id
- side_type
- harga_doc_per_ekor
- harga_pakan_starter_per_kg
- harga_pakan_finisher_per_kg
- fcr_estimasi
- ovk_per_kg
- operasional_per_kg
- faktor_doc_per_kg

## 6.4. Output hitung
Boleh disimpan di tabel yang sama atau dihitung oleh service.

Contoh output:
- rata_rata_harga_pakan
- hpp
- doc_per_kg
- bep_dasar_per_kg
- bep_total_per_kg

## 6.5. Aturan penting
Jika output disimpan, harus selalu bisa dihitung ulang dari input.

---

# 7. Aturan Data Kunjungan Lapangan

## 7.1. Kunjungan lapangan harus jadi histori, bukan overwrite
Setiap kunjungan harus menjadi record baru.

Jangan membuat satu kolom catatan kunjungan di kontrak lalu terus ditimpa.

## 7.2. Data minimal kunjungan
- contract_id
- field_officer_id
- visit_date
- chicken_condition_notes
- cage_condition_notes
- problem_notes
- follow_up_notes

## 7.3. Lampiran
Jika nanti mendukung foto, gunakan tabel atau media relation terpisah.

---

# 8. Aturan Data Recording Performa

## 8.1. Recording harus periodik
Setiap catatan performa harus punya tanggal.

## 8.2. Data minimal recording
- contract_id
- record_date
- population
- mortality
- body_weight
- feed_consumption
- notes

## 8.3. Jangan campur data performa dengan tabel kontrak
Kontrak adalah header.
Recording performa adalah detail histori.

---

# 9. Aturan Data Penjualan Livebird

## 9.1. Penjualan livebird adalah transaksi akhir penting
Setiap penjualan harus terkait ke kontrak.

## 9.2. Data minimal
- contract_id
- bakul_id
- sale_date
- total_quantity_ekor
- total_weight_kg
- average_weight_kg
- sale_price_per_kg
- total_sale_amount
- notes

## 9.3. Nilai total
`total_sale_amount` boleh disimpan, tetapi harus bisa diturunkan dari:
- total_weight_kg
- sale_price_per_kg

atau dari formula lain yang dipakai.

---

# 10. Aturan Normalisasi

## 10.1. Hindari duplikasi yang tidak perlu
Jangan ulang data yang sama di banyak tabel tanpa alasan.

## 10.2. Simpan snapshot jika untuk histori
Duplikasi boleh dilakukan jika tujuannya menjaga histori kontrak.

## 10.3. Jangan terlalu agresif menormalisasi
Karena ini ERP internal, desain harus tetap praktis.
Jangan membuat relasi terlalu pecah jika justru mempersulit query dan maintenance.

---

# 11. Aturan Soft Delete

## 11.1. Master data penting sebaiknya menggunakan soft delete
Contoh:
- plasmas
- farms
- cages
- bakuls
- field_officers
- sapronas

## 11.2. Transaksi penting lebih aman tidak dihapus
Untuk data seperti:
- contracts
- livebird_sales
- field_visits
- performance_records

lebih baik:
- tidak dihapus permanen
- gunakan status atau audit log

---

# 12. Aturan Audit

## 12.1. Data yang wajib diaudit
Minimal perubahan berikut harus mudah ditelusuri:
- perubahan status kontrak
- perubahan parameter biaya
- perubahan nilai penjualan
- perubahan data master penting

## 12.2. Audit log
Disarankan punya tabel `audit_logs` dengan kolom:
- user_id
- auditable_type
- auditable_id
- action
- old_values
- new_values
- created_at

---

# 13. Aturan Indexing

## 13.1. Foreign key wajib diindex
Kolom seperti berikut wajib memiliki index:
- plasma_id
- farm_id
- cage_id
- check_in_id
- contract_id
- field_officer_id
- bakul_id

## 13.2. Kolom pencarian umum
Index tambahan dipertimbangkan untuk:
- contract_number
- status
- check_in_date
- sale_date
- visit_date
- record_date

## 13.3. Unique index
Gunakan unique index untuk data yang harus unik:
- contract_number
- kode plasma jika ada
- kode kandang jika ada

---

# 14. Aturan Tipe Data

## 14.1. Harga dan angka desimal
Gunakan decimal untuk nilai uang dan angka hitung.

Contoh:
- decimal(15,2) untuk uang
- decimal(10,2) atau decimal(10,3) untuk berat dan rasio

## 14.2. Integer
Gunakan integer untuk:
- jumlah ekor
- populasi
- mortalitas

## 14.3. Text
Gunakan text untuk:
- catatan
- deskripsi masalah
- tindak lanjut

## 14.4. Enum atau string status
Untuk status, gunakan pendekatan yang konsisten.
Bisa string terkontrol atau enum sesuai kebutuhan project.

---

# 15. Aturan Format Satuan

## 15.1. Satuan harus jelas di nama kolom
Contoh:
- harga_doc_per_ekor
- harga_pakan_starter_per_kg
- total_weight_kg
- sale_price_per_kg

## 15.2. Jangan buat nama kolom ambigu
Hindari nama seperti:
- harga_doc
- berat
- total

Lebih baik:
- harga_doc_per_ekor
- total_weight_kg
- total_sale_amount

---

# 16. Aturan Evolusi Database

## 16.1. Semua perubahan schema harus lewat migration
Jangan ubah tabel langsung manual di production tanpa migration.

## 16.2. Migration harus aman
Migration harus:
- jelas
- kecil
- fokus
- bisa ditelusuri

## 16.3. Jangan gabung terlalu banyak perubahan dalam satu migration
Contoh buruk:
satu migration membuat 8 tabel sekaligus dan 20 perubahan acak.

Lebih baik:
- create_plasmas_table
- create_farms_table
- create_cages_table
- create_contracts_table

## 16.4. Setiap migration penting harus disertai catatan bisnis
Kalau perlu, tambahkan komentar di code atau changelog.

---

# 17. Aturan untuk Laravel Eloquent

## 17.1. Setiap tabel utama harus punya model
Contoh:
- Plasma
- Farm
- Cage
- FieldOfficer
- Bakul
- CheckIn
- Contract
- ContractCostParameter
- FieldVisit
- PerformanceRecord
- LivebirdSale

## 17.2. Relasi harus didefinisikan lengkap
Setiap model wajib memiliki relasi yang relevan.

## 17.3. Jangan taruh logika rumus di model jika terlalu besar
Model boleh punya accessor sederhana,
tetapi kalkulasi besar seperti HPP dan BEP sebaiknya di service class.

---

# 18. Tabel Minimal Versi Awal

Untuk V1, minimal siapkan tabel ini:

- users
- plasmas
- farms
- cages
- field_officers
- bakuls
- check_ins
- contracts
- contract_cost_parameters
- livebird_sales

Opsional V1.5:
- field_visits
- performance_records
- sapronas
- saprona_distributions

---

# 19. Contoh Struktur Konseptual

## plasmas
- id
- code
- name
- address
- phone
- area
- is_active
- notes
- created_at
- updated_at
- deleted_at

## farms
- id
- plasma_id
- name
- address
- location_notes
- is_active
- created_at
- updated_at
- deleted_at

## cages
- id
- farm_id
- code
- name
- capacity
- is_active
- created_at
- updated_at
- deleted_at

## check_ins
- id
- plasma_id
- farm_id
- cage_id
- check_in_date
- initial_population
- notes
- created_at
- updated_at

## contracts
- id
- check_in_id
- plasma_id
- farm_id
- cage_id
- contract_number
- contract_date
- status
- notes
- created_at
- updated_at

## contract_cost_parameters
- id
- contract_id
- side_type
- harga_doc_per_ekor
- harga_pakan_starter_per_kg
- harga_pakan_finisher_per_kg
- fcr_estimasi
- ovk_per_kg
- operasional_per_kg
- faktor_doc_per_kg
- rata_rata_harga_pakan
- hpp
- doc_per_kg
- bep_dasar_per_kg
- bep_total_per_kg
- created_at
- updated_at

## livebird_sales
- id
- contract_id
- bakul_id
- sale_date
- total_quantity_ekor
- total_weight_kg
- average_weight_kg
- sale_price_per_kg
- total_sale_amount
- notes
- created_at
- updated_at

---

# 20. Kesimpulan

Database ERP MJS harus dibangun dengan prinsip:
- kontrak sebagai pusat transaksi
- input rumus disimpan lengkap
- relasi antar entitas jelas
- histori tidak hilang
- hasil hitung dapat ditelusuri
- struktur tabel mudah diimplementasikan di Laravel + Filament