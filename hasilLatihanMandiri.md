# Standarisasi Coding: Tugas Pengujian dan Integrasi Kode

## Deskripsi
Project latihan penerapan standar pengujian (AAA dan `should...when...`) serta integrasi kode dengan GitHub Actions pada modul `User` dan `ShoppingCart`.

## Teknologi
- PHP 8.2
- PHPUnit 10 (testing)
- PHP_CodeSniffer dengan standar PSR-12 (linting dan formatting)
- Composer (dependensi)
- GitHub Actions (CI)

## Cara Menjalankan
```bash
composer install
composer test
composer run test:coverage
composer run lint
composer run coverage:check
```

## Struktur
- `src/`: source code
- `tests/`: unit test
- `scripts/`: script pendukung (cek coverage)
- `.github/workflows/`: konfigurasi CI

## Author
- Nama: Moch. Bimo Abi Supyan
- NIM: E41250904
- Golongan : C