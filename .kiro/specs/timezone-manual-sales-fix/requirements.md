# Requirements Document

## Introduction

Sistem penjualan manual saat ini memiliki masalah dengan penanganan zona waktu pada form tambah dan edit data penjualan. Input tanggal dan waktu tidak otomatis mengikuti zona waktu yang dikonfigurasi (Asia/Jakarta), sehingga menyebabkan ketidaksesuaian antara waktu yang ditampilkan dengan waktu aktual sistem.

## Glossary

-   **Manual Sales Form**: Form untuk menambah atau mengedit data penjualan manual
-   **Timezone**: Zona waktu yang digunakan sistem (Asia/Jakarta)
-   **Date Input**: Input field untuk tanggal pada form (daily, weekly, monthly, yearly)
-   **Browser Timezone**: Zona waktu yang digunakan oleh browser pengguna
-   **Server Timezone**: Zona waktu yang dikonfigurasi di server aplikasi

## Requirements

### Requirement 1

**User Story:** Sebagai admin, saya ingin input tanggal pada form tambah penjualan otomatis menampilkan tanggal sesuai zona waktu Asia/Jakarta, sehingga data yang diinput akurat dengan waktu lokal.

#### Acceptance Criteria

1. WHEN admin membuka form tambah penjualan THEN sistem SHALL menampilkan tanggal default sesuai zona waktu Asia/Jakarta
2. WHEN admin memilih tipe periode "Harian" THEN input tanggal SHALL menampilkan tanggal hari ini dalam zona waktu Asia/Jakarta
3. WHEN admin memilih tipe periode "Mingguan" THEN input minggu SHALL menampilkan minggu saat ini dalam zona waktu Asia/Jakarta
4. WHEN admin memilih tipe periode "Bulanan" THEN input bulan SHALL menampilkan bulan saat ini dalam zona waktu Asia/Jakarta
5. WHEN admin memilih tipe periode "Tahunan" THEN input tanggal lengkap SHALL menampilkan tanggal hari ini dalam zona waktu Asia/Jakarta

### Requirement 2

**User Story:** Sebagai admin, saya ingin input tanggal pada form edit penjualan menampilkan tanggal yang tersimpan sesuai zona waktu Asia/Jakarta, sehingga saya dapat melihat dan mengedit waktu dengan benar.

#### Acceptance Criteria

1. WHEN admin membuka form edit penjualan THEN sistem SHALL menampilkan tanggal order yang tersimpan dalam zona waktu Asia/Jakarta
2. WHEN data order memiliki tipe periode "Harian" THEN input tanggal SHALL menampilkan tanggal order dalam zona waktu Asia/Jakarta
3. WHEN data order memiliki tipe periode "Mingguan" THEN input minggu SHALL menampilkan minggu order dalam zona waktu Asia/Jakarta
4. WHEN data order memiliki tipe periode "Bulanan" THEN input bulan dan tanggal SHALL menampilkan bulan dan tanggal order dalam zona waktu Asia/Jakarta
5. WHEN data order memiliki tipe periode "Tahunan" THEN input tanggal lengkap SHALL menampilkan tanggal order dalam zona waktu Asia/Jakarta

### Requirement 3

**User Story:** Sebagai admin, saya ingin data penjualan yang disimpan menggunakan zona waktu Asia/Jakarta, sehingga konsisten dengan zona waktu sistem.

#### Acceptance Criteria

1. WHEN admin menyimpan data penjualan baru THEN sistem SHALL menyimpan tanggal dalam zona waktu Asia/Jakarta
2. WHEN admin mengupdate data penjualan THEN sistem SHALL menyimpan perubahan tanggal dalam zona waktu Asia/Jakarta
3. WHEN sistem memproses input tanggal dari form THEN sistem SHALL mengkonversi input ke zona waktu Asia/Jakarta sebelum menyimpan
4. WHEN sistem menampilkan data penjualan di list THEN sistem SHALL menampilkan tanggal dalam zona waktu Asia/Jakarta

### Requirement 4

**User Story:** Sebagai admin, saya ingin timestamp "Diupdate" pada list penjualan menampilkan waktu dalam zona waktu Asia/Jakarta, sehingga saya dapat melihat kapan data terakhir diubah dengan akurat.

#### Acceptance Criteria

1. WHEN sistem menampilkan list penjualan manual THEN kolom "Diupdate" SHALL menampilkan waktu dalam format zona waktu Asia/Jakarta
2. WHEN admin melihat detail penjualan THEN timestamp created_at dan updated_at SHALL ditampilkan dalam zona waktu Asia/Jakarta
3. WHEN sistem mencatat audit log THEN waktu perubahan SHALL dicatat dalam zona waktu Asia/Jakarta
