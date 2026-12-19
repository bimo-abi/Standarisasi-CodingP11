# Dokumen Strategi Standarisasi Kode dan Otomasi CI/CD

## 1. Identifikasi Masalah
Skenario saat ini melibatkan tim berjumlah **15 developer** yang melakukan pengembangan dalam satu repositori dengan alur kerja tanpa pengamanan memadai (commit langsung ke branch `main`), ketiadaan pipeline CI/CD, *test coverage* rendah di angka 25%, serta kemunculan bug pada lingkungan *production* setiap minggu.

| **No** | **Masalah** | **Dampak** | **Akar Masalah** |
|---|---|---|---|
| **1** | **Commit langsung ke branch `main`** (tanpa Pull Request & Code Review) | Kode yang belum teruji atau mengandung kesalahan masuk langsung ke kode utama, memicu konflik kode antar-developer, dan sering merusak aplikasi (*broken main*). | Tidak ada aturan *branch protection* dan belum diterapkannya budaya *peer review* sebelum kode digabungkan. |
| **2** | **Tidak ada pipeline CI/CD** | Pengujian dan proses *deployment* dilakukan secara manual sehingga rentan *human error*, lambat, dan sering terjadi perbedaan lingkungan antara lokal dan *production*. | Belum ada investasi waktu untuk membangun otomasi *build*, *testing*, dan *deployment* pada repositori. |
| **3** | **Test coverage hanya 25%** | Banyak alur logika bisnis penting tidak terlindungi pengujian otomatis; perubahan kecil pada satu fitur sering merusak fitur lain secara diam-diam (*regression bug*). | Tidak ada standar minimum pengujian untuk fitur baru dan developer tidak terbiasa menulis *unit test*. |
| **4** | **Bug di *production* muncul setiap minggu** | Kepercayaan pengguna menurun, waktu tim habis untuk melakukan perbaikan darurat (*hotfix*), dan jadwal pengembangan fitur baru terus tertunda. | Akumulasi dari ketiadaan validasi kode (review), minimnya *automated test* (25%), dan proses rilis manual tanpa *quality gate*. |

---

## 2. Prioritas Standar

### Prioritas 1: Branch Protection dan Code Review
* **Alasan:** Ini adalah langkah pertahanan paling cepat dan murah (tanpa perlu konfigurasi infrastruktur rumit) untuk menghentikan kebocoran kode rusak langsung ke branch `main` dari 15 developer.
* **Aksi:**
  * Mengaktifkan aturan *Branch Protection* pada branch `main` (memblokir *direct push* dan *force push*).
  * Mewajibkan alur *Pull Request* (PR) untuk setiap perubahan kode.
  * Menetapkan syarat minimal 1–2 persetujuan (*approval*) dari developer lain sebelum PR dapat di-merge.
  * Menyediakan *PR Template* standar agar konteks perubahan jelas saat di-review.

### Prioritas 2: Implementasi CI (Continuous Integration) Sederhana
* **Alasan:** Membantu *reviewer* mendeteksi kesalahan sintaks, pelanggaran gaya kode (*coding style*), dan kegagalan tes dasar secara otomatis sebelum kode ditinjau oleh manusia.
* **Aksi:**
  * Membuat file konfigurasi CI (misalnya GitHub Actions di `.github/workflows/ci.yml`).
  * Menjalankan *linter* / pengecekan standar format kode (seperti PSR-12 / PHP_CodeSniffer / Pint) pada setiap PR.
  * Menjalankan seluruh *unit test* yang sudah ada (meski masih 25%) secara otomatis pada setiap PR.
  * Mengaktifkan aturan *Require status checks to pass before merging* agar PR dengan tes gagal tidak bisa di-merge.

### Prioritas 3: Menaikkan Test Coverage Secara Bertahap
* **Alasan:** Mengejar target tinggi sekaligus akan menghambat kecepatan kerja tim; peningkatan bertahap memastikan tim beradaptasi sambil tetap merilis fitur.
* **Aksi:**
  * Mewajibkan setiap fitur baru atau perbaikan bug (*bugfix*) menyertakan *unit test* yang relevan.
  * Mengaktifkan laporan *code coverage* (menggunakan PCOV atau Xdebug) di dalam pipeline CI.
  * Menetapkan target pencapaian bertahap dari 25% menjadi 50%, lalu menuju 70% dengan memprioritaskan modul inti (*core business logic*).

### Prioritas 4: Quality Gate Ketat dan CD (Continuous Deployment)
* **Alasan:** Setelah fondasi pengujian dan kualitas kode stabil, rilis ke server dapat diotomatisasi sepenuhnya tanpa mengorbankan keamanan maupun stabilitas aplikasi.
* **Aksi:**
  * Menambahkan *Quality Gate* otomatis di CI (misalnya menolak PR jika *coverage* turun di bawah ambang batas atau terdapat temuan *static analysis* / PHPStan).
  * Membangun pipeline CD untuk otomatis melakukan *deploy* ke lingkungan *staging* setiap kali ada *merge* ke `main`.
  * Menerapkan *automated deployment* (dengan mekanisme *rollback* cepat) menuju lingkungan *production*.

---

## 3. Roadmap 3 Bulan

### Bulan 1: Fokus pada Fondasi (Alur Kerja & CI Dasar)
* **Minggu 1:** Mengaktifkan *Branch Protection* di `main`, menyepakati konvensi penamaan branch dan *commit*, serta menerapkan *PR Template*.
* **Minggu 2:** Menerapkan aturan wajib *Code Review* untuk seluruh 15 developer dan menyepakati standar penulisan kode (*coding standard*).
* **Minggu 3:** Membangun pipeline CI pertama yang menjalankan pengecekan *linter* dan *existing unit test* pada setiap PR.
* **Minggu 4:** Evaluasi proses *code review* bulan pertama dan mengatasi hambatan (*bottleneck*) waktu tunggu PR.

### Bulan 2: Peningkatan Test Coverage ke 50%
* **Minggu 5:** Mengintegrasikan laporan *code coverage* otomatis ke dalam pipeline CI dan memetakan modul kritis yang belum teruji.
* **Minggu 6:** Mengadakan sesi berbagi internal (*knowledge sharing*) penulisan *unit test* efektif untuk 15 developer.
* **Minggu 7:** Mewajibkan *unit test* untuk semua kode baru dan mulai menulis tes untuk modul lama berisiko tinggi (target *coverage* mencapai 38–40%).
* **Minggu 8:** Mengunci ambang batas minimum *coverage* di CI pada angka **50%** sebagai syarat lulus PR.

### Bulan 3: Otomasi Penuh & Target Coverage 70%
* **Minggu 9:** Menambahkan alat *Static Analysis* ke dalam CI sebagai bagian dari *Quality Gate* otomatis.
* **Minggu 10:** Melanjutkan penambahan tes pada fitur inti hingga *test coverage* menyentuh angka **70%**.
* **Minggu 11:** Membangun pipeline *Continuous Delivery/Deployment* (CD) otomatis ke lingkungan *staging* dan *production* lengkap dengan skrip migrasi dan *rollback*.
* **Minggu 12:** Audit menyeluruh alur CI/CD, penyesuaian aturan *Quality Gate*, serta peninjauan pencapaian metrik keberhasilan.

---

## 4. Metrik Keberhasilan

| **Metrik** | **Baseline (Kondisi Awal)** | **Target (Akhir Bulan 3)** | **Keterangan / Cara Pengukuran** |
|---|---|---|---|
| **Test Coverage** | 25% | **≥ 70%** | Diukur otomatis melalui laporan PCOV/PHPUnit pada setiap eksekusi pipeline CI. |
| **Bug Production per Minggu** | 3–5 bug / minggu *(rutin tiap minggu)* | **≤ 1 bug / bulan** *(0 bug kritis)* | Dihitung dari tiket *incident* atau *hotfix* yang muncul di lingkungan *production*. |
| **Waktu Merge PR** | 0 jam *(langsung commit ke `main`)* | **< 24 jam** | Rata-rata durasi sejak PR dibuat hingga berhasil di-merge ke `main`. |
| **Broken Main per Bulan** | 4–8 kali / bulan | **0 kali / bulan** | Frekuensi branch `main` gagal di-*build*, gagal tes, atau menyebabkan *downtime*. |
| **Waktu Code Review** | Tidak ada *(0 menit)* | **< 4 jam** *(respons pertama)* | Rata-rata waktu tunggu PR hingga mendapatkan *review* pertama dari rekan tim. |
