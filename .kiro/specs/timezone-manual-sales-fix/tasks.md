# Implementation Plan

-   [x] 1. Update ManualSalesController untuk timezone handling



    -   Modifikasi method `create()` untuk mengirim tanggal default dalam timezone Asia/Jakarta
    -   Modifikasi method `edit()` untuk mengkonversi tanggal order ke timezone Asia/Jakarta
    -   Pastikan semua tanggal yang dikirim ke view menggunakan timezone Asia/Jakarta
    -   _Requirements: 1.1, 1.2, 1.3, 1.4, 1.5, 2.1, 2.2, 2.3, 2.4, 2.5_



-   [ ] 2. Update ManualSalesService untuk timezone consistency

    -   Modifikasi method `determineSaleDate()` untuk parsing tanggal dengan timezone Asia/Jakarta
    -   Update `createManualSale()` untuk menyimpan tanggal dengan timezone Asia/Jakarta
    -   Update `updateManualSale()` untuk menyimpan tanggal dengan timezone Asia/Jakarta
    -   _Requirements: 3.1, 3.2, 3.3_

-   [ ]\* 2.1 Write property test for date storage consistency

    -   **Property 1: Date storage consistency**
    -   **Validates: Requirements 3.1, 3.2**

-   [ ]\* 2.2 Write property test for date input conversion



    -   **Property 2: Date input conversion**
    -   **Validates: Requirements 3.3**

-   [x] 3. Update create.blade.php untuk timezone display



    -   Update default values untuk semua input tanggal menggunakan timezone Asia/Jakarta
    -   Pastikan JavaScript tidak mengubah timezone saat user berinteraksi dengan form
    -   _Requirements: 1.1, 1.2, 1.3, 1.4, 1.5_



-   [ ] 4. Update edit.blade.php untuk timezone display

    -   Update semua input tanggal untuk menampilkan nilai dalam timezone Asia/Jakarta
    -   Pastikan nilai yang ditampilkan sesuai dengan tipe periode yang dipilih
    -   _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5_

-   [ ] 5. Update index.blade.php untuk timezone display



    -   Format kolom tanggal dan "Diupdate" menggunakan timezone Asia/Jakarta
    -   Pastikan semua timestamp ditampilkan dengan format yang konsisten
    -   _Requirements: 3.4, 4.1_

-   [ ]\* 5.1 Write property test for list display timezone

    -   **Property 3: List display timezone**
    -   **Validates: Requirements 3.4, 4.1**

-   [ ] 6. Update show.blade.php untuk timezone display

    -   Format semua timestamp (created_at, updated_at, paid_at) dengan timezone Asia/Jakarta
    -   Pastikan audit log timestamps juga menggunakan timezone yang benar
    -   _Requirements: 4.2, 4.3_




-   [ ]\* 6.1 Write property test for detail display timezone

    -   **Property 4: Detail display timezone**
    -   **Validates: Requirements 4.2**

-   [ ]\* 6.2 Write property test for audit log timezone

    -   **Property 5: Audit log timezone**
    -   **Validates: Requirements 4.3**

-   [ ] 7. Checkpoint - Pastikan semua tests passing
    -   Ensure all tests pass, ask the user if questions arise.
