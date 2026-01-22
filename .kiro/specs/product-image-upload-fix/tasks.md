# Implementation Plan

-   [x] 1. Diagnose dan perbaiki masalah storage dan permission




    -   Periksa konfigurasi storage link dan permission file
    -   Pastikan symbolic link `public/storage` -> `storage/app/public` ada dan berfungsi
    -   Verifikasi permission direktori dan file foto yang sudah ada
    -   _Requirements: 1.1, 2.2_



-   [ ] 1.1 Write property test for file accessibility

    -   **Property 1: File Upload and Accessibility**
    -   **Validates: Requirements 1.1, 2.2**

-   [ ] 2. Perbaiki PhotoService untuk handling permission yang benar

    -   Update method `uploadPhoto` untuk set permission file yang tepat
    -   Update method `generateThumbnails` untuk set permission direktori dan file
    -   Tambahkan explicit permission setting setelah file storage
    -   _Requirements: 1.1, 1.4_

-   [ ] 2.1 Write property test for file format validation

    -   **Property 2: File Format Validation**
    -   **Validates: Requirements 1.2, 3.5**

-   [ ] 2.2 Write property test for upload success confirmation

    -   **Property 3: Upload Success Confirmation**
    -   **Validates: Requirements 1.3**

-   [ ] 3. Perbaiki URL generation di ProductPhoto model

    -   Review dan perbaiki method `getOriginalUrlAttribute`, `getMediumUrlAttribute`, `getThumbnailUrlAttribute`
    -   Pastikan URL yang dihasilkan konsisten dengan struktur file storage
    -   Tambahkan file existence check sebelum generate URL
    -   _Requirements: 1.4, 2.1, 3.4_

-   [ ] 3.1 Write property test for URL generation consistency

    -   **Property 4: URL Generation Consistency**
    -   **Validates: Requirements 1.4, 3.4**

-   [ ] 4. Perbaiki logic photo replacement

    -   Update PhotoService untuk proper handling foto replacement
    -   Pastikan foto lama dihapus ketika foto baru diupload sebagai primary
    -   Update logic `setPrimaryPhoto` untuk konsistensi
    -   _Requirements: 1.5, 3.1_

-   [ ] 4.1 Write property test for photo replacement

    -   **Property 5: Photo Replacement**
    -   **Validates: Requirements 1.5**

-   [ ] 5. Perbaiki tampilan foto di halaman edit produk

    -   Review dan perbaiki template `admin/products/edit.blade.php`
    -   Pastikan foto gallery menampilkan thumbnail dengan benar
    -   Tambahkan error handling untuk foto yang tidak dapat dimuat
    -   _Requirements: 2.1, 2.3, 2.4_

-   [ ] 5.1 Write property test for image display rendering

    -   **Property 6: Image Display Rendering**
    -   **Validates: Requirements 2.1**

-   [ ] 6. Implementasi file size optimization

    -   Review dan perbaiki logic resize di `generateThumbnails`
    -   Pastikan file hasil resize lebih kecil atau sama dengan original
    -   Tambahkan quality setting yang optimal untuk JPEG
    -   _Requirements: 3.3_

-   [ ] 6.1 Write property test for file size optimization

    -   **Property 7: File Size Optimization**
    -   **Validates: Requirements 3.3**

-   [ ] 7. Implementasi cleanup operations

    -   Perbaiki method `deletePhoto` untuk cleanup yang lebih thorough
    -   Tambahkan cleanup untuk foto orphan
    -   Update logic penghapusan produk untuk cleanup foto terkait
    -   _Requirements: 3.1, 3.2_

-   [ ] 7.1 Write property test for cleanup operations

    -   **Property 8: Cleanup Operations**
    -   **Validates: Requirements 3.1, 3.2**

-   [ ] 8. Tambahkan graceful error handling

    -   Implementasi placeholder image untuk foto yang tidak ditemukan
    -   Tambahkan try-catch yang lebih comprehensive di PhotoService
    -   Update error messages untuk lebih informatif
    -   _Requirements: 2.3, 2.4, 3.5_

-   [ ] 9. Testing dan validasi

    -   Test upload foto baru dan verifikasi dapat ditampilkan
    -   Test replacement foto existing
    -   Test akses URL foto langsung di browser
    -   Verifikasi tidak ada error 403/404 di console
    -   _Requirements: All_

-   [ ] 10. Checkpoint - Pastikan semua tests passing
    -   Ensure all tests pass, ask the user if questions arise.
