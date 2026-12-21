# WebGIS Persebaran Satuan Pendidikan Aman Bencana (SPAB) Kabupaten Sleman

## 1. Deskripsi Produk

**WebGIS Persebaran Satuan Pendidikan Aman Bencana (SPAB) Kabupaten Sleman** merupakan aplikasi Sistem Informasi Geografis berbasis web yang dikembangkan untuk menyajikan informasi spasial mengenai persebaran satuan pendidikan yang termasuk dalam program Satuan Pendidikan Aman Bencana (SPAB) di Kabupaten Sleman, Daerah Istimewa Yogyakarta.

Aplikasi ini mengintegrasikan data lokasi satuan pendidikan dengan informasi atribut dan batas administrasi wilayah ke dalam peta digital interaktif. Pengguna dapat melihat persebaran lokasi sekolah, menelusuri informasi setiap satuan pendidikan, serta mengenali karakteristik wilayah tempat sekolah berada.

Pengembangan WebGIS ini dilatarbelakangi oleh pentingnya informasi geografis dalam mendukung upaya pengurangan risiko bencana di lingkungan pendidikan. Kabupaten Sleman memiliki karakteristik wilayah dengan potensi ancaman bencana, terutama aktivitas vulkanik Gunung Merapi. Oleh karena itu, informasi mengenai lokasi dan karakteristik satuan pendidikan menjadi salah satu aspek yang dapat mendukung pemahaman terhadap kondisi kebencanaan di lingkungan sekolah.

## 2. Latar Belakang

Satuan Pendidikan Aman Bencana (SPAB) merupakan upaya untuk membangun lingkungan pendidikan yang aman dan tangguh terhadap bencana. Program ini mendorong satuan pendidikan agar mampu mengenali risiko, meningkatkan kesiapsiagaan, serta mengembangkan kapasitas warga sekolah dalam menghadapi potensi bencana.

Informasi mengenai persebaran satuan pendidikan SPAB memiliki nilai penting dalam memahami cakupan program berdasarkan lokasi geografis. Namun, penyajian informasi yang hanya berbentuk tabel belum sepenuhnya memberikan gambaran mengenai pola persebaran sekolah dan keterkaitannya dengan wilayah administrasi.

Melalui pemanfaatan teknologi WebGIS, data satuan pendidikan dapat divisualisasikan secara spasial sehingga lebih mudah dipahami dan ditelusuri. Pengguna tidak hanya memperoleh informasi mengenai identitas sekolah, tetapi juga dapat mengetahui posisi geografis dan wilayah administratifnya melalui peta interaktif.

## 3. Tujuan Pengembangan

Pengembangan WebGIS ini bertujuan untuk menyediakan media informasi geografis yang menyajikan persebaran satuan pendidikan SPAB di Kabupaten Sleman secara interaktif dan informatif.

Secara lebih khusus, aplikasi ini dikembangkan untuk:

- Memvisualisasikan persebaran lokasi satuan pendidikan SPAB dalam bentuk peta digital.
- Menyediakan informasi atribut satuan pendidikan berdasarkan data yang tersedia.
- Mempermudah pencarian dan penelusuran lokasi sekolah.
- Mengintegrasikan informasi lokasi sekolah dengan batas administrasi wilayah.
- Memberikan gambaran awal mengenai distribusi satuan pendidikan SPAB sebagai informasi pendukung dalam memahami kesiapsiagaan bencana di lingkungan pendidikan.

## 4. Cakupan Wilayah

Wilayah kajian dalam pengembangan WebGIS ini mencakup seluruh wilayah administratif **Kabupaten Sleman, Daerah Istimewa Yogyakarta**.

Informasi spasial disajikan berdasarkan lokasi geografis satuan pendidikan dan batas administrasi wilayah. Cakupan tersebut memungkinkan pengguna untuk mengamati persebaran sekolah pada tingkat wilayah serta mengenali lokasi satuan pendidikan berdasarkan kecamatan dan desa/kalurahan.

## 5. Teknologi Pengembangan

WebGIS dikembangkan dengan memanfaatkan beberapa teknologi yang saling terintegrasi untuk mengelola, menyimpan, memproses, dan menampilkan informasi geografis.

| Teknologi | Fungsi dalam Pengembangan |
|---|---|
| **PHP** | Mengelola proses pada sisi server, menghubungkan aplikasi dengan basis data, serta menyajikan informasi kepada pengguna. |
| **MySQL** | Menyimpan data atribut satuan pendidikan, termasuk identitas sekolah dan informasi lokasi. |
| **HTML5** | Membentuk struktur dan elemen halaman aplikasi WebGIS. |
| **CSS3** | Mengatur desain visual, tata letak, warna, tipografi, dan responsivitas tampilan. |
| **JavaScript** | Mengatur interaksi dan fungsi dinamis pada halaman WebGIS. |
| **LeafletJS** | Menampilkan peta interaktif, marker lokasi sekolah, dan komponen navigasi peta. |
| **GeoServer** | Mengelola serta menyediakan layanan data geospasial untuk ditampilkan pada aplikasi. |
| **Bootstrap 5** | Mendukung penyusunan antarmuka yang responsif dan konsisten pada berbagai ukuran layar. |

Integrasi teknologi tersebut memungkinkan informasi spasial dan atribut disajikan dalam satu aplikasi berbasis web sehingga pengguna dapat mengakses informasi tanpa harus menggunakan perangkat lunak SIG desktop.

## 6. Sumber dan Jenis Data

Data yang digunakan dalam pengembangan WebGIS terdiri atas data spasial dan data atribut yang saling melengkapi.

### A. Data Spasial

Data spasial digunakan untuk menggambarkan posisi geografis objek dan batas wilayah kajian, meliputi:

- **Data koordinat satuan pendidikan:** digunakan untuk menentukan posisi setiap sekolah pada peta digital. Data koordinat terdiri atas nilai longitude (X) dan latitude (Y).
- **Data batas administrasi Kabupaten Sleman:** digunakan sebagai acuan wilayah kajian dan konteks geografis.
- **Data batas administrasi kecamatan:** digunakan untuk memperlihatkan pembagian wilayah administratif serta membantu memahami persebaran sekolah.

### B. Data Atribut

Data atribut berisi informasi deskriptif mengenai masing-masing satuan pendidikan, antara lain:

- Nama satuan pendidikan.
- Bentuk pendidikan.
- Status satuan pendidikan.
- Kecamatan.
- Desa/kalurahan.
- Dusun.
- Tahun.
- Informasi ancaman bencana.
- Koordinat geografis.

Data tersebut digunakan untuk mendukung identifikasi objek, pencarian informasi, dan penyajian karakteristik setiap satuan pendidikan.

### C. Referensi dan Sumber Data

Sumber data yang digunakan dalam pengembangan produk meliputi:

1. **Data Satuan Pendidikan Aman Bencana (SPAB):** data persebaran dan informasi satuan pendidikan yang digunakan sebagai data utama aplikasi. Salah satu referensi data SPAB dapat diakses melalui portal data BNPB: https://data.bnpb.go.id/dataset/sebaran-satuan-pendidikan-aman-bencana1
2. **Data batas administrasi wilayah:** digunakan sebagai referensi spasial untuk menggambarkan pembagian wilayah administratif Kabupaten Sleman.
3. **Data koordinat lokasi sekolah:** digunakan untuk menentukan posisi geografis setiap satuan pendidikan pada peta.


## 7. Fitur Utama Aplikasi

### A. Halaman Beranda

Halaman beranda merupakan tampilan awal aplikasi yang memberikan pengenalan mengenai SPAB, tujuan pengembangan WebGIS, serta gambaran umum informasi yang tersedia. Halaman ini dirancang untuk membantu pengguna memahami fungsi aplikasi sebelum mengakses informasi lebih lanjut.
![Tampilan halaman beranda WebGIS SPAB](image-1.png)



### B. Peta Persebaran SPAB

Fitur peta interaktif menyajikan lokasi satuan pendidikan SPAB di Kabupaten Sleman dalam bentuk titik geografis. Pengguna dapat melakukan navigasi peta, memperbesar dan memperkecil tampilan, serta mengamati persebaran sekolah berdasarkan posisi geografisnya.
![Peta persebaran satuan pendidikan SPAB](image-2.png)

### C. Informasi Lokasi Sekolah

Setiap objek sekolah pada peta dapat dipilih untuk menampilkan informasi atribut yang tersedia. Informasi tersebut membantu pengguna mengenali identitas dan karakteristik satuan pendidikan berdasarkan data yang tersimpan. 
![Informasi lokasi satuan pendidikan](image-3.png)

### D. Database SPAB

Fitur database menyajikan data satuan pendidikan dalam bentuk tabel. Penyajian ini memungkinkan pengguna menelusuri informasi secara sistematis, membaca atribut sekolah, serta memperoleh gambaran data secara lebih terstruktur.
![Tampilan database SPAB](image-4.png)

### E. Pencarian dan Filter Data

Fitur pencarian dan penyaringan membantu pengguna menemukan satuan pendidikan berdasarkan informasi tertentu, seperti nama sekolah atau wilayah administrasi, sesuai dengan fungsi yang tersedia pada aplikasi.
![Fitur pencarian dan filter data](image-5.png)

## 12. Identitas Pengembang

**Nama:** Meylita Anjarwati  
**NIM:** 25/557850/SV/26247  
**Program Studi:** Sistem Informasi Geografis  
**Institusi:** Universitas Gadjah Mada  

**Mata Kuliah:** Pemrograman Geospasial Berbasis Web  
**Jenis Produk:** WebGIS Persebaran Satuan Pendidikan Aman Bencana Kabupaten Sleman  

**Repository GitHub:**  
https://github.com/MeylitaAnjarwati/pgweb2026-project_SPAB

---