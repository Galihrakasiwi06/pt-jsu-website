# Design Document

## Overview

Sistem upload dan tampilan foto produk saat ini mengalami masalah dimana foto tidak dapat ditampilkan dengan benar setelah upload, menghasilkan error 403 (Forbidden) dan 404 (Not Found). Masalah ini kemungkinan disebabkan oleh:

1. **Permission Issues**: File foto tidak memiliki permission yang tepat untuk diakses oleh web server
2. **Storage Link Issues**: Symbolic link antara `public/storage` dan `storage/app/public` mungkin tidak terkonfigurasi dengan benar
3. **URL Generation Issues**: URL yang dihasilkan untuk mengakses foto mungkin tidak sesuai dengan struktur direktori yang sebenarnya
4. **File Path Issues**: Path penyimpanan foto mungkin tidak konsisten dengan path yang digunakan untuk mengakses foto

## Architecture

Sistem foto produk terdiri dari beberapa komponen utama:

```
┌─────────────────┐    ┌──────────────────┐    ┌─────────────────┐
│   Upload Form   │───▶│ PhotoController  │───▶│  PhotoService   │
│   (Blade View)  │    │                  │    │                 │
└─────────────────┘    └──────────────────┘    └─────────────────┘
                                │                        │
                                ▼                        ▼
┌─────────────────┐    ┌──────────────────┐    ┌─────────────────┐
│ Display Gallery │◀───│   ProductPhoto   │◀───│ File Storage    │
│   (Blade View)  │    │     Model        │    │ (storage/app/   │
└─────────────────┘    └──────────────────┘    │     public)     │
                                                └─────────────────┘
```

## Components and Interfaces

### 1. PhotoService

-   **Responsibility**: Mengelola upload, resize, dan penyimpanan foto
-   **Key Methods**:
    -   `uploadPhoto(UploadedFile $file, int $productId): ProductPhoto`
    -   `generateThumbnails(string $originalPath, int $productId): array`
    -   `deletePhoto(ProductPhoto $photo): bool`

### 2. ProductPhotoController

-   **Responsibility**: Menangani HTTP requests untuk operasi foto
-   **Key Methods**:
    -   `store(Request $request, Product $product): RedirectResponse`
    -   `destroy(Product $product, ProductPhoto $photo): RedirectResponse`
    -   `setPrimary(Product $product, ProductPhoto $photo): RedirectResponse`

### 3. ProductPhoto Model

-   **Responsibility**: Representasi data foto dan URL generation
-   **Key Attributes**: `original_path`, `medium_path`, `thumbnail_path`, `is_primary`
-   **Key Methods**: `getOriginalUrlAttribute()`, `getMediumUrlAttribute()`, `getThumbnailUrlAttribute()`

### 4. File Storage System

-   **Disk**: `public` disk menggunakan `storage/app/public`
-   **URL Base**: `APP_URL/storage`
-   **Directory Structure**: `products/{product_id}/{size}/{filename}`

## Data Models

### ProductPhoto Model

```php
class ProductPhoto extends Model
{
    protected $fillable = [
        'product_id',
        'filename',
        'original_path',
        'medium_path',
        'thumbnail_path',
        'is_primary',
        'sort_order',
        'file_size',
        'mime_type'
    ];

    // URL Accessors
    public function getOriginalUrlAttribute(): string
    public function getMediumUrlAttribute(): string
    public function getThumbnailUrlAttribute(): string
}
```

### File Storage Structure

```
storage/app/public/
└── products/
    └── {product_id}/
        ├── original/
        │   └── product-photo-{timestamp}-{uniqid}.{ext}
        ├── medium/
        │   └── product-photo-{timestamp}-{uniqid}.{ext}
        └── thumbnail/
            └── product-photo-{timestamp}-{uniqid}.{ext}
```

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

### Property Reflection

Setelah menganalisis semua properties yang diidentifikasi dalam prework, beberapa properties dapat dikombinasikan untuk menghindari redundansi:

-   Properties 1.1 dan 2.2 dapat dikombinasikan menjadi satu property tentang file accessibility
-   Properties 1.4 dan 3.4 dapat dikombinasikan menjadi satu property tentang URL consistency
-   Properties 3.1 dan 3.2 dapat dikombinasikan menjadi satu property tentang cleanup operations

### Core Properties

**Property 1: File Upload and Accessibility**
_For any_ valid image file uploaded to the system, the file should be stored with correct permissions and be accessible via its generated URL without 403 or 404 errors
**Validates: Requirements 1.1, 2.2**

**Property 2: File Format Validation**
_For any_ file uploaded to the system, only files with allowed MIME types (jpeg, jpg, png, gif) should be accepted, and invalid formats should be rejected with clear error messages
**Validates: Requirements 1.2, 3.5**

**Property 3: Upload Success Confirmation**
_For any_ successful photo upload, the system should return a success response and create a ProductPhoto record with valid paths
**Validates: Requirements 1.3**

**Property 4: URL Generation Consistency**
_For any_ stored photo, the generated URLs (original, medium, thumbnail) should be consistent and point to accessible files
**Validates: Requirements 1.4, 3.4**

**Property 5: Photo Replacement**
_For any_ product with existing photos, uploading a new primary photo should properly replace the old one and maintain only the new photo as primary
**Validates: Requirements 1.5**

**Property 6: Image Display Rendering**
_For any_ product with photos, the edit page should render the photo gallery with correct thumbnail URLs and primary photo indicators
**Validates: Requirements 2.1**

**Property 7: File Size Optimization**
_For any_ uploaded image, the system should generate optimized versions (medium: max 800px, thumbnail: max 300px) that are smaller than or equal to the original file size
**Validates: Requirements 3.3**

**Property 8: Cleanup Operations**
_For any_ photo deletion or replacement operation, the system should remove orphaned files from storage to prevent storage bloat
**Validates: Requirements 3.1, 3.2**

## Error Handling

### File Permission Errors

-   **Issue**: Files stored without proper read permissions
-   **Solution**: Ensure files are stored with 644 permissions and directories with 755
-   **Implementation**: Add explicit permission setting after file storage

### Storage Link Errors

-   **Issue**: Symbolic link between `public/storage` and `storage/app/public` missing
-   **Solution**: Verify and recreate storage link if necessary
-   **Implementation**: Add artisan command check in deployment process

### URL Generation Errors

-   **Issue**: Generated URLs don't match actual file locations
-   **Solution**: Ensure consistent path generation between storage and URL creation
-   **Implementation**: Centralize URL generation logic in model accessors

### File Not Found Errors

-   **Issue**: Files referenced in database but missing from storage
-   **Solution**: Add file existence checks before URL generation
-   **Implementation**: Graceful fallback to placeholder images

## Testing Strategy

### Dual Testing Approach

The testing strategy combines unit testing and property-based testing to ensure comprehensive coverage:

**Unit Tests**:

-   Test specific upload scenarios with known file types
-   Test error conditions with invalid files
-   Test UI rendering with mock data
-   Test controller responses and redirects

**Property-Based Tests**:

-   Use **PHPUnit with Faker** for property-based testing
-   Configure each property test to run minimum 100 iterations
-   Test universal properties across random valid inputs
-   Verify system behavior with generated test data

**Property-Based Testing Requirements**:

-   Each property-based test must run minimum 100 iterations
-   Each test must be tagged with format: `**Feature: product-image-upload-fix, Property {number}: {property_text}**`
-   Each correctness property must be implemented by a single property-based test
-   Tests should use smart generators that constrain to valid input space

**Testing Framework**: PHPUnit with Faker for property-based testing capabilities

### Test Categories

1. **Upload Tests**: Verify file upload, validation, and storage
2. **Display Tests**: Verify photo rendering and URL accessibility
3. **Permission Tests**: Verify file permissions and web server access
4. **Cleanup Tests**: Verify orphaned file removal
5. **Integration Tests**: End-to-end upload and display workflow
