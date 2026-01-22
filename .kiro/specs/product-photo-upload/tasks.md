# Implementation Plan - Product Photo Upload

-   [ ] 1. Setup database dan model untuk product photos

    -   [x] 1.1 Buat migration untuk tabel product_photos



        -   Buat file migration dengan schema lengkap (id, product_id, filename, paths, is_primary, sort_order, dll)
        -   Tambahkan foreign key constraint dengan CASCADE delete
        -   Tambahkan index untuk performa (product_id + is_primary, product_id + sort_order)
        -   _Requirements: 1.4, 2.1, 3.1_



    -   [ ] 1.2 Buat model ProductPhoto dengan relationships dan accessors

        -   Buat model ProductPhoto dengan fillable fields dan casts
        -   Implementasi relationship belongsTo Product
        -   Buat accessor untuk URL (original_url, medium_url, thumbnail_url)


        -   Buat scope primary() dan ordered()
        -   _Requirements: 1.4, 2.1, 2.2_

    -   [ ] 1.3 Update model Product dengan relationship ke ProductPhoto

        -   Tambahkan relationship hasMany photos()
        -   Tambahkan relationship hasOne primaryPhoto()
        -   Buat accessor getPrimaryPhotoUrlAttribute()
        -   _Requirements: 2.1, 5.1_

    -   [ ]\* 1.4 Tulis property test untuk primary photo uniqueness invariant
        -   **Property 4: Primary photo uniqueness invariant**
        -   **Validates: Requirements 3.2**
        -   Generate random products dengan multiple photos


        -   Verify hanya satu photo yang memiliki is_primary = true per product
        -   _Requirements: 3.2_

-   [ ] 2. Implementasi PhotoService untuk image processing

    -   [ ] 2.1 Buat PhotoService dengan method uploadPhoto()

        -   Implementasi validasi file (format dan ukuran)
        -   Generate unique filename dengan timestamp
        -   Simpan original file ke storage
        -   Panggil generateThumbnails()
        -   Buat record ProductPhoto di database
        -   Return ProductPhoto model
        -   _Requirements: 1.2, 1.3, 1.4_

    -   [x]\* 2.2 Tulis property test untuk file validation



        -   **Property 1: File validation**
        -   **Validates: Requirements 1.2, 1.3**
        -   Generate random files dengan berbagai format dan ukuran
        -   Verify hanya file valid yang diterima (JPG/JPEG/PNG/GIF, max 5MB)
        -   _Requirements: 1.2, 1.3_

    -   [ ] 2.3 Implementasi method generateThumbnails() dengan Intervention Image

        -   Install package intervention/image
        -   Buat thumbnail version (max width 300px)
        -   Buat medium version (max width 800px)
        -   Pertahankan aspect ratio
        -   Optimize file size
        -   Return array dengan paths
        -   _Requirements: 6.1, 6.2, 6.4, 6.5_

    -   [ ]\* 2.4 Tulis property test untuk aspect ratio preservation

        -   **Property 11: Aspect ratio preservation**
        -   **Validates: Requirements 6.4**
        -   Upload random images dengan berbagai dimensi
        -   Verify aspect ratio resized images sama dengan original
        -   _Requirements: 6.4_



    -   [ ]\* 2.5 Tulis property test untuk file size optimization

        -   **Property 12: File size optimization**
        -   **Validates: Requirements 6.5**
        -   Upload random images
        -   Verify ukuran file thumbnail dan medium <= original
        -   _Requirements: 6.5_

    -   [ ] 2.6 Implementasi method deletePhoto()

        -   Hapus file original dari storage
        -   Hapus file medium dari storage
        -   Hapus file thumbnail dari storage
        -   Hapus record dari database


        -   Handle error jika file tidak ditemukan
        -   _Requirements: 4.2, 4.3_

    -   [ ]\* 2.7 Tulis property test untuk complete photo deletion


        -   **Property 7: Complete photo deletion**
        -   **Validates: Requirements 4.2, 4.3**
        -   Generate random photos
        -   Delete photo dan verify semua files dan DB record terhapus
        -   _Requirements: 4.2, 4.3_

    -   [ ] 2.8 Implementasi method setPrimaryPhoto()

        -   Set is_primary = false untuk semua foto produk lain
        -   Set is_primary = true untuk foto yang dipilih
        -   Gunakan database transaction untuk consistency
        -   _Requirements: 3.1, 3.2_


    -   [ ] 2.9 Implementasi auto-set primary untuk foto pertama

        -   Cek apakah produk sudah punya primary photo
        -   Jika belum, set foto yang baru diupload sebagai primary
        -   _Requirements: 3.3_

    -   [ ]\* 2.10 Tulis property test untuk single photo auto-primary

        -   **Property 5: Single photo auto-primary**
        -   **Validates: Requirements 3.3**
        -   Upload foto ke produk tanpa foto
        -   Verify foto otomatis jadi primary
        -   _Requirements: 3.3_



    -   [ ] 2.11 Implementasi auto-reassign primary saat primary photo dihapus

        -   Detect jika foto yang dihapus adalah primary
        -   Jika masih ada foto lain, set foto pertama (by sort_order) sebagai primary
        -   _Requirements: 3.4_

    -   [ ]\* 2.12 Tulis property test untuk primary photo reassignment
        -   **Property 6: Primary photo reassignment on deletion**
        -   **Validates: Requirements 3.4**
        -   Delete primary photo dari produk dengan multiple photos
        -   Verify foto lain otomatis jadi primary
        -   _Requirements: 3.4_

-   [ ] 3. Buat ProductPhotoController untuk handle requests

    -   [ ] 3.1 Buat ProductPhotoController dengan method store()

        -   Validasi request (photos array, max 5MB per file, image formats)
        -   Loop through uploaded files
        -   Panggil PhotoService->uploadPhoto() untuk setiap file
        -   Collect success dan error messages
        -   Return redirect dengan flash messages
        -   _Requirements: 1.1, 1.2, 1.3, 1.4, 7.1, 7.2, 7.3_



    -   [ ]\* 3.2 Tulis property test untuk batch upload completeness

        -   **Property 14: Batch upload completeness**
        -   **Validates: Requirements 7.3**
        -   Upload batch dengan N valid files
        -   Verify semua N files tersimpan dengan DB records


        -   _Requirements: 7.3_

    -   [ ]\* 3.3 Tulis property test untuk individual validation in batch

        -   **Property 13: Individual validation in batch upload**


        -   **Validates: Requirements 7.2, 7.4**
        -   Upload batch dengan mix valid dan invalid files
        -   Verify setiap file divalidasi independent
        -   Verify valid files tetap diproses meski ada yang invalid
        -   _Requirements: 7.2, 7.4_

    -   [ ] 3.4 Implementasi method destroy()

        -   Authorize admin access
        -   Panggil PhotoService->deletePhoto()
        -   Return redirect dengan success message
        -   Handle error dengan try-catch
        -   _Requirements: 4.1, 4.2, 4.3, 4.4_

    -   [ ] 3.5 Implementasi method setPrimary()



        -   Authorize admin access
        -   Panggil PhotoService->setPrimaryPhoto()
        -   Return redirect dengan success message
        -   _Requirements: 3.1, 3.2_

    -   [ ] 3.6 Implementasi method reorder() untuk sorting photos

        -   Validate request (array of photo IDs dengan order)


        -   Update sort_order untuk setiap photo
        -   Return JSON response
        -   _Requirements: 2.3_

    -   [ ]\* 3.7 Tulis unit tests untuk controller methods
        -   Test store dengan valid files
        -   Test store dengan invalid files

        -   Test destroy
        -   Test setPrimary
        -   Test reorder
        -   Test authorization (admin only)
        -   _Requirements: 1.1, 3.1, 4.1_

-   [x] 4. Buat routes untuk photo management


    -   [ ] 4.1 Tambahkan routes di routes/web.php
        -   POST /admin/products/{product}/photos - store
        -   DELETE /admin/products/{product}/photos/{photo} - destroy
        -   POST /admin/products/{product}/photos/{photo}/set-primary - setPrimary
        -   POST /admin/products/{product}/photos/reorder - reorder
        -   Gunakan middleware auth dan admin

        -   _Requirements: 1.1, 3.1, 4.1_

-   [ ] 5. Buat admin interface untuk photo management

    -   [ ] 5.1 Update halaman admin/products/edit.blade.php dengan section photo gallery

        -   Tampilkan existing photos dalam grid
        -   Tampilkan indicator untuk primary photo


        -   Tambahkan tombol "Set as Primary" untuk setiap foto
        -   Tambahkan tombol "Delete" dengan konfirmasi
        -   Tampilkan preview image untuk setiap foto
        -   _Requirements: 2.1, 2.2, 2.4_



    -   [ ] 5.2 Buat form upload dengan multiple file support

        -   Tambahkan input file dengan attribute multiple
        -   Tambahkan drag & drop area (optional: gunakan Dropzone.js)
        -   Tampilkan preview sebelum upload
        -   Tambahkan progress indicator
        -   _Requirements: 1.1, 7.1_

    -   [x] 5.3 Implementasi JavaScript untuk photo gallery interactions


        -   Handle click "Set as Primary" dengan AJAX
        -   Handle click "Delete" dengan konfirmasi modal
        -   Handle drag & drop untuk reorder photos
        -   Update UI setelah actions berhasil
        -   _Requirements: 2.3, 3.1, 4.1_

    -   [ ] 5.4 Tambahkan styling untuk photo gallery
        -   Grid layout untuk photos
        -   Highlight untuk primary photo (border atau badge)
        -   Hover effects untuk action buttons
        -   Responsive design untuk mobile

        -   _Requirements: 2.2_

-   [ ] 6. Update customer-facing views untuk display photos

    -   [ ] 6.1 Update resources/views/products/index.blade.php

        -   Tampilkan primary photo untuk setiap produk

        -   Gunakan thumbnail version untuk performa
        -   Tampilkan placeholder jika produk tidak punya foto
        -   _Requirements: 5.1, 5.5_

    -   [ ] 6.2 Update resources/views/products/show.blade.php

        -   Tampilkan primary photo dalam ukuran besar (medium version)
        -   Tampilkan thumbnail gallery untuk foto lainnya
        -   Implementasi click thumbnail untuk switch main image
        -   Tambahkan zoom on hover (optional)
        -   Tampilkan placeholder jika tidak ada foto
        -   _Requirements: 5.2, 5.3, 5.4, 5.5_

    -   [ ] 6.3 Update ProductController untuk eager load photos


        -   Tambahkan ->with('photos') pada query products
        -   Tambahkan ->with('primaryPhoto') untuk optimasi
        -   _Requirements: 5.1, 5.2_

    -   [ ]\* 6.4 Tulis property test untuk primary photo display
        -   **Property 8: Primary photo display on product list**
        -   **Validates: Requirements 5.1**
        -   Generate random products dengan photos
        -   Verify product list menampilkan foto dengan is_primary = true
        -   _Requirements: 5.1_

-   [ ] 7. Implementasi error handling dan logging

    -   [x] 7.1 Tambahkan try-catch blocks di PhotoService


        -   Handle storage errors
        -   Handle image processing errors
        -   Handle database errors
        -   Log errors dengan context
        -   _Requirements: 8.1, 8.4_


    -   [ ] 7.2 Implementasi graceful degradation untuk thumbnail errors

        -   Jika thumbnail generation gagal, tetap simpan original
        -   Log error untuk review
        -   Set thumbnail_path dan medium_path ke null
        -   _Requirements: 8.4_



    -   [ ]\* 7.3 Tulis property test untuk graceful degradation

        -   **Property 17: Graceful degradation for thumbnail errors**
        -   **Validates: Requirements 8.4**
        -   Simulate thumbnail generation error

        -   Verify original photo tetap tersimpan
        -   Verify error di-log
        -   _Requirements: 8.4_




    -   [ ] 7.4 Implementasi transaction consistency checks

        -   Gunakan DB::transaction() untuk upload
        -   Rollback jika ada error
        -   Clean up uploaded files jika transaction gagal
        -   _Requirements: 8.2, 8.3_

    -   [ ]\* 7.5 Tulis property test untuk transaction consistency

        -   **Property 15: Transaction consistency on upload failure**
        -   **Validates: Requirements 8.2**
        -   Simulate upload failure
        -   Verify tidak ada orphaned DB records
        -   _Requirements: 8.2_

    -   [ ] 7.6 Tambahkan user-friendly error messages
        -   Buat array error messages dalam bahasa Indonesia
        -   Map technical errors ke user-friendly messages
        -   Tampilkan di flash messages
        -   _Requirements: 8.1, 8.5_

-   [ ] 8. Buat placeholder image default

    -   [ ] 8.1 Tambahkan default placeholder image
        -   Buat atau download placeholder image
        -   Simpan di public/images/placeholder-product.png
        -   Update views untuk gunakan placeholder jika tidak ada foto
        -   _Requirements: 5.5_

-   [ ] 9. Setup storage dan permissions

    -   [ ] 9.1 Konfigurasi Laravel storage

        -   Pastikan storage/app/public/products directory exists
        -   Run php artisan storage:link jika belum
        -   Set proper permissions (775 untuk directories)
        -   _Requirements: 1.4_

    -   [ ] 9.2 Update .gitignore
        -   Tambahkan storage/app/public/products/\* ke .gitignore
        -   Kecuali .gitkeep file
        -   _Requirements: 1.4_

-   [ ] 10. Checkpoint - Pastikan semua tests passing

    -   Jalankan semua unit tests
    -   Jalankan semua property tests
    -   Fix any failing tests
    -   Ensure all tests pass, ask the user if questions arise.

-   [ ] 11. Migration untuk existing products (optional)

    -   [ ] 11.1 Buat artisan command untuk migrate existing images

        -   Baca existing 'image' field dari products table
        -   Copy file ke struktur baru
        -   Buat ProductPhoto records
        -   Set sebagai primary photo
        -   _Requirements: 1.4_

    -   [ ]\* 11.2 Tulis tests untuk migration command
        -   Test dengan products yang punya image
        -   Test dengan products tanpa image
        -   Test idempotency (run twice tidak error)

-   [ ] 12. Documentation dan cleanup

    -   [ ]\* 12.1 Buat dokumentasi penggunaan fitur

        -   Cara upload foto
        -   Cara set primary photo
        -   Cara delete foto
        -   Troubleshooting common issues

    -   [ ]\* 12.2 Update README dengan informasi storage requirements
        -   Minimum disk space
        -   PHP extensions required (GD atau Imagick)
        -   Permission requirements
