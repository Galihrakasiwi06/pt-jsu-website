# Requirements Document

## Introduction

Fitur upload foto produk memungkinkan admin untuk menambahkan, mengubah, dan menghapus foto-foto produk dalam sistem e-commerce. Fitur ini akan meningkatkan tampilan visual produk dan membantu pelanggan membuat keputusan pembelian yang lebih baik dengan melihat gambar produk yang jelas.

## Glossary

-   **System**: Aplikasi e-commerce berbasis Laravel
-   **Admin**: Pengguna dengan hak akses administrator yang dapat mengelola produk
-   **Product**: Item yang dijual dalam sistem e-commerce
-   **Photo**: File gambar digital dalam format JPG, JPEG, PNG, atau GIF
-   **Primary Photo**: Foto utama yang ditampilkan sebagai gambar thumbnail produk
-   **Photo Gallery**: Kumpulan foto-foto yang terkait dengan satu produk
-   **Storage**: Sistem penyimpanan file Laravel untuk menyimpan foto produk

## Requirements

### Requirement 1

**User Story:** Sebagai admin, saya ingin menambahkan foto ke produk, sehingga pelanggan dapat melihat tampilan visual produk tersebut.

#### Acceptance Criteria

1. WHEN admin mengakses halaman edit produk, THEN THE System SHALL menampilkan form upload foto dengan tombol untuk memilih file
2. WHEN admin memilih file foto, THEN THE System SHALL memvalidasi bahwa file adalah format gambar yang valid (JPG, JPEG, PNG, GIF)
3. WHEN admin memilih file foto, THEN THE System SHALL memvalidasi bahwa ukuran file tidak melebihi 5MB
4. WHEN admin mengupload foto yang valid, THEN THE System SHALL menyimpan foto ke storage dan membuat record di database
5. WHEN foto berhasil diupload, THEN THE System SHALL menampilkan preview foto yang baru diupload

### Requirement 2

**User Story:** Sebagai admin, saya ingin melihat semua foto yang terkait dengan produk, sehingga saya dapat mengelola galeri foto produk dengan mudah.

#### Acceptance Criteria

1. WHEN admin mengakses halaman edit produk, THEN THE System SHALL menampilkan semua foto yang terkait dengan produk tersebut
2. WHEN menampilkan foto, THEN THE System SHALL menunjukkan foto mana yang merupakan foto utama (primary photo)
3. WHEN produk memiliki lebih dari satu foto, THEN THE System SHALL menampilkan foto-foto dalam urutan yang dapat diatur
4. WHEN menampilkan foto, THEN THE System SHALL menyediakan tombol aksi untuk setiap foto (set as primary, delete)

### Requirement 3

**User Story:** Sebagai admin, saya ingin menetapkan foto utama untuk produk, sehingga foto yang paling representatif ditampilkan sebagai thumbnail.

#### Acceptance Criteria

1. WHEN admin mengklik tombol "Set as Primary" pada foto, THEN THE System SHALL menetapkan foto tersebut sebagai foto utama
2. WHEN foto ditetapkan sebagai foto utama, THEN THE System SHALL menghapus status primary dari foto lain yang terkait dengan produk yang sama
3. WHEN produk hanya memiliki satu foto, THEN THE System SHALL secara otomatis menetapkan foto tersebut sebagai foto utama
4. WHEN foto utama dihapus dan masih ada foto lain, THEN THE System SHALL secara otomatis menetapkan foto pertama yang tersisa sebagai foto utama

### Requirement 4

**User Story:** Sebagai admin, saya ingin menghapus foto produk, sehingga saya dapat menghapus foto yang tidak relevan atau berkualitas buruk.

#### Acceptance Criteria

1. WHEN admin mengklik tombol delete pada foto, THEN THE System SHALL menampilkan konfirmasi penghapusan
2. WHEN admin mengkonfirmasi penghapusan, THEN THE System SHALL menghapus file foto dari storage
3. WHEN admin mengkonfirmasi penghapusan, THEN THE System SHALL menghapus record foto dari database
4. WHEN foto berhasil dihapus, THEN THE System SHALL menampilkan notifikasi sukses dan memperbarui tampilan galeri foto

### Requirement 5

**User Story:** Sebagai pelanggan, saya ingin melihat foto-foto produk, sehingga saya dapat mengevaluasi produk sebelum membeli.

#### Acceptance Criteria

1. WHEN pelanggan mengakses halaman daftar produk, THEN THE System SHALL menampilkan foto utama untuk setiap produk
2. WHEN pelanggan mengakses halaman detail produk, THEN THE System SHALL menampilkan foto utama dalam ukuran besar
3. WHEN produk memiliki lebih dari satu foto, THEN THE System SHALL menampilkan thumbnail foto-foto lainnya
4. WHEN pelanggan mengklik thumbnail foto, THEN THE System SHALL mengganti foto utama yang ditampilkan dengan foto yang diklik
5. WHEN produk tidak memiliki foto, THEN THE System SHALL menampilkan placeholder image default

### Requirement 6

**User Story:** Sebagai admin, saya ingin sistem mengoptimalkan foto yang diupload, sehingga website tetap cepat dimuat tanpa mengorbankan kualitas visual.

#### Acceptance Criteria

1. WHEN foto diupload, THEN THE System SHALL membuat versi thumbnail dengan lebar maksimal 300px
2. WHEN foto diupload, THEN THE System SHALL membuat versi medium dengan lebar maksimal 800px
3. WHEN foto diupload, THEN THE System SHALL menyimpan foto original untuk keperluan download atau zoom
4. WHEN membuat versi resize, THEN THE System SHALL mempertahankan aspect ratio foto original
5. WHEN membuat versi resize, THEN THE System SHALL mengoptimalkan kualitas gambar untuk mengurangi ukuran file

### Requirement 7

**User Story:** Sebagai admin, saya ingin menambahkan multiple foto sekaligus, sehingga saya dapat mengupload galeri foto produk dengan lebih efisien.

#### Acceptance Criteria

1. WHEN admin mengakses form upload foto, THEN THE System SHALL mendukung pemilihan multiple file sekaligus
2. WHEN admin memilih multiple file, THEN THE System SHALL memvalidasi setiap file secara individual
3. WHEN admin mengupload multiple foto, THEN THE System SHALL memproses dan menyimpan semua foto yang valid
4. WHEN ada file yang tidak valid dalam batch upload, THEN THE System SHALL menampilkan pesan error untuk file tersebut dan tetap memproses file yang valid
5. WHEN multiple foto berhasil diupload, THEN THE System SHALL menampilkan semua foto baru dalam galeri

### Requirement 8

**User Story:** Sebagai system administrator, saya ingin sistem menangani error upload dengan baik, sehingga data tetap konsisten dan user mendapat feedback yang jelas.

#### Acceptance Criteria

1. WHEN upload foto gagal karena masalah storage, THEN THE System SHALL menampilkan pesan error yang informatif
2. WHEN upload foto gagal, THEN THE System SHALL tidak membuat record di database
3. WHEN penghapusan foto gagal, THEN THE System SHALL menampilkan pesan error dan tidak mengubah status di database
4. WHEN terjadi error saat membuat thumbnail, THEN THE System SHALL tetap menyimpan foto original dan mencatat error di log
5. IF storage penuh, THEN THE System SHALL menampilkan pesan error yang jelas kepada admin
