# RUMUS MJS

## Nama Dokumen
Rumus Dasar ERP MJS (Mitra Jantan Sentosa)

## Tujuan
Dokumen ini menjelaskan rumus-rumus dasar yang digunakan dalam ERP MJS untuk menghitung biaya, BEP, dan dasar evaluasi kontrak kemitraan.

Dokumen ini dibuat agar:
- developer memahami logika bisnis dengan benar
- AI coding assistant di VS Code / Windsurf tidak salah tafsir
- rumus dapat diterjemahkan ke database, service class, dan UI form Laravel
- semua perhitungan dapat ditelusuri dari input ke output

---

# 1. Konteks Bisnis

ERP MJS adalah sistem internal untuk mengelola kemitraan pejantan dengan struktur:

- Asri Jaya = penyedia saprona
- MJS = inti / pengelola kemitraan
- Plasma = peternak mitra
- Bakul = pembeli hasil livebird

Sistem harus mampu menghitung komponen biaya dari sisi:
- Inti
- Plasma

Tujuannya agar sistem bisa membandingkan:
- biaya inti
- biaya plasma
- selisih BEP
- dasar harga kontrak
- dasar perlindungan margin plasma

---

# 2. Definisi Istilah Penting

## Inti
Harga atau biaya yang didapat oleh pihak inti.

## Plasma
Harga atau biaya yang didapat oleh pihak plasma.

## HPP
HPP dalam konteks rumus ini adalah biaya pakan.

## BEP/kg
Break Even Point per kg livebird.

## OVK/kg
Biaya obat, vitamin, dan kimia per kg livebird.

## Operasional/kg
Biaya operasional per kg livebird, yang meliputi:
- biaya ABK
- gas
- sekam

## Livebird
Ayam hidup yang dijual ke bakul.

## FCR
Feed Conversion Ratio, yaitu rasio kebutuhan pakan terhadap hasil bobot hidup.

---

# 3. Input Dasar Rumus

Semua komponen ini nantinya diinput satu per satu di ERP.

## Input harga dan parameter
- Harga DOC per ekor
- Harga pakan starter per kg
- Harga pakan finisher per kg
- FCR estimasi
- OVK per kg livebird
- Operasional per kg livebird

Semua input harus bisa disimpan untuk dua sisi:
- versi inti
- versi plasma

---

# 4. Rumus Dasar

## 4.1. Rata-rata Harga Pakan
Rata-rata harga pakan digunakan sebagai dasar menghitung HPP pakan.

Rumus:

`Rata-rata Harga Pakan = (Harga Pakan Starter/kg + Harga Pakan Finisher/kg) / 2`

### Keterangan
- digunakan untuk menyederhanakan biaya pakan menjadi satu angka rata-rata
- berlaku terpisah untuk sisi inti dan sisi plasma

---

## 4.2. HPP
HPP adalah biaya pakan.

Rumus:

`HPP = Rata-rata Harga Pakan × FCR`

Atau bisa ditulis langsung:

`HPP = ((Harga Pakan Starter/kg + Harga Pakan Finisher/kg) / 2) × FCR`

### Keterangan
- HPP di sini hanya untuk biaya pakan
- belum termasuk DOC
- belum termasuk OVK
- belum termasuk operasional

---

## 4.3. DOC per kg Livebird
Harga DOC awalnya berbasis per ekor, lalu dikonversi ke basis kg livebird.

Rumus:

`DOC per kg = Harga DOC/ekor × 0,9`

### Keterangan
- faktor 0,9 dipakai sebagai faktor konversi sesuai konsep bisnis MJS yang sedang digunakan
- sistem harus menyimpan faktor ini sebagai parameter agar bisa diubah jika nanti diperlukan

---

## 4.4. OVK per kg Livebird
OVK adalah biaya obat, vitamin, dan kimia per kg livebird.

Rumus:

`OVK per kg = input manual`

### Keterangan
- nilai ini diinput manual oleh user
- disimpan per kontrak atau parameter biaya
- dapat berbeda antara inti dan plasma

---

## 4.5. Operasional per kg Livebird
Operasional adalah biaya operasional per kg livebird.

Komponen operasional meliputi:
- ABK
- gas
- sekam

Rumus:

`Operasional per kg = input manual`

### Keterangan
- nilai ini diinput manual oleh user
- disimpan per kontrak atau parameter biaya
- dapat berbeda antara inti dan plasma

---

# 5. Rumus BEP

## 5.1. BEP Dasar per kg
BEP dasar adalah HPP ditambah DOC per kg.

Rumus:

`BEP Dasar/kg = HPP + (Harga DOC × 0,9)`

### Keterangan
- ini adalah bentuk BEP yang muncul pada simulasi awal
- hanya menghitung pakan dan DOC
- belum memasukkan OVK dan operasional

---

## 5.2. BEP Total per kg
BEP total adalah biaya penuh per kg livebird.

Rumus:

`BEP Total/kg = HPP + (Harga DOC × 0,9) + OVK/kg + Operasional/kg`

### Keterangan
- ini adalah bentuk BEP yang paling lengkap
- rumus ini yang sebaiknya dijadikan dasar hitung ERP
- semua komponen harus dapat dilihat rinci oleh user

---

# 6. Struktur Hitung untuk Dua Sisi

Sistem harus menghitung rumus yang sama untuk dua pihak:

## 6.1. Sisi Inti
Input:
- harga DOC inti
- harga starter inti
- harga finisher inti
- FCR inti
- OVK inti
- operasional inti

Output:
- HPP inti
- DOC/kg inti
- BEP dasar inti
- BEP total inti

## 6.2. Sisi Plasma
Input:
- harga DOC plasma
- harga starter plasma
- harga finisher plasma
- FCR plasma
- OVK plasma
- operasional plasma

Output:
- HPP plasma
- DOC/kg plasma
- BEP dasar plasma
- BEP total plasma

---

# 7. Selisih Biaya

Sistem harus mampu menghitung selisih biaya antara inti dan plasma.

## 7.1. Selisih HPP
Rumus:

`Selisih HPP = HPP Plasma - HPP Inti`

## 7.2. Selisih BEP Dasar
Rumus:

`Selisih BEP Dasar = BEP Dasar Plasma - BEP Dasar Inti`

## 7.3. Selisih BEP Total
Rumus:

`Selisih BEP Total = BEP Total Plasma - BEP Total Inti`

### Tujuan
Selisih ini penting untuk:
- melihat gap biaya inti vs plasma
- menentukan dasar perlindungan margin plasma
- menjadi acuan evaluasi skema kontrak

---

# 8. Prinsip Implementasi di ERP

## 8.1. Semua komponen harus diinput terpisah
Jangan hanya menyimpan hasil akhir.

ERP harus menyimpan:
- harga DOC
- harga starter
- harga finisher
- FCR
- OVK
- operasional

agar semua hasil hitung bisa ditelusuri.

## 8.2. Semua hasil hitung harus otomatis
User hanya input komponen.
Sistem yang menghitung:
- rata-rata harga pakan
- HPP
- DOC per kg
- BEP dasar
- BEP total
- selisih biaya

## 8.3. Semua rumus harus bisa diaudit
Setiap nilai hasil harus bisa dijelaskan dari input mana saja rumus itu berasal.

## 8.4. Rumus tidak boleh ditanam sembarangan di controller
Implementasi Laravel sebaiknya memakai:
- service class
- action class
- calculator class

Contoh:
- `MjsCostCalculator`
- `ContractBepCalculator`
- `PlasmaMarginCalculator`

---

# 9. Struktur Data yang Disarankan

## Input dasar biaya kontrak
Minimal sistem memiliki field:

- contract_id
- side_type (`inti` atau `plasma`)
- harga_doc_per_ekor
- harga_pakan_starter_per_kg
- harga_pakan_finisher_per_kg
- fcr_estimasi
- ovk_per_kg
- operasional_per_kg
- faktor_doc_per_kg

## Output hitung
Bisa disimpan atau dihitung otomatis:

- rata_rata_harga_pakan
- hpp
- doc_per_kg
- bep_dasar_per_kg
- bep_total_per_kg

---

# 10. Contoh Alur Hitung

## Input contoh sisi inti
- Harga DOC = 1700
- Harga Starter = 8300
- Harga Finisher = 8100
- FCR = 2.5
- OVK/kg = 500
- Operasional/kg = 2000

### Perhitungan
Rata-rata harga pakan:

`(8300 + 8100) / 2 = 8200`

HPP:

`8200 × 2.5 = 20500`

DOC per kg:

`1700 × 0.9 = 1530`

BEP Dasar:

`20500 + 1530 = 22030`

BEP Total:

`20500 + 1530 + 500 + 2000 = 25030`

---

## Input contoh sisi plasma
- Harga DOC = 2700
- Harga Starter = 9300
- Harga Finisher = 9100
- FCR = 2.5
- OVK/kg = 600
- Operasional/kg = 2000

### Perhitungan
Rata-rata harga pakan:

`(9300 + 9100) / 2 = 9200`

HPP:

`9200 × 2.5 = 23000`

DOC per kg:

`2700 × 0.9 = 2430`

BEP Dasar:

`23000 + 2430 = 25430`

BEP Total:

`23000 + 2430 + 600 + 2000 = 28030`

---

# 11. Catatan Penting untuk Developer

- jangan menyamakan HPP dengan BEP
- HPP hanya biaya pakan
- BEP adalah total biaya per kg
- OVK dan operasional harus tetap dipisah sebagai komponen
- semua input biaya harus mendukung dua sisi: inti dan plasma
- angka faktor `0.9` jangan di-hardcode permanen tanpa parameter
- semua perhitungan harus konsisten dalam satuan per kg livebird

---

# 12. Status Dokumen
Dokumen ini adalah dasar rumus awal ERP MJS.
Dokumen ini akan menjadi referensi untuk:
- desain database
- service perhitungan
- form input kontrak
- simulasi biaya
- evaluasi margin

Jika ada perubahan kebijakan bisnis, dokumen ini harus diperbarui dan diberi versi.