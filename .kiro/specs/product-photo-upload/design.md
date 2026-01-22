# Design Document - Product Photo Upload

## Overview

Fitur upload foto produk akan memungkinkan admin untuk mengelola galeri foto untuk setiap produk dalam sistem e-commerce. Sistem ini akan mendukung multiple foto per produk, dengan satu foto ditetapkan sebagai foto utama (primary). Foto akan dioptimalkan secara otomatis dalam berbagai ukuran untuk performa website yang optimal.

Implementasi akan menggunakan Laravel Storage untuk manajemen file, Intervention Image untuk image processing, dan relasi one-to-many antara Product dan ProductPhoto.

## Architecture

### High-Level Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                        Admin Interface                       │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │ Product Edit │  │ Photo Upload │  │ Photo Gallery│      │
│  │     Form     │  │   Component  │  │  Management  │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│                    Controller Layer                          │
│  ┌──────────────────────────────────────────────────────┐   │
│  │         ProductPhotoController                       │   │
│  │  - store()    - destroy()    - setPrimary()         │   │
│  └──────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│                     Service Layer                            │
│  ┌──────────────────────────────────────────────────────┐   │
│  │           PhotoService                               │   │
│  │  - uploadPhoto()      - deletePhoto()                │   │
│  │  - generateThumbnails()  - setPrimaryPhoto()         │   │
│  └──────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│                      Model Layer                             │
│  ┌──────────────┐              ┌──────────────┐            │
│  │   Product    │──────────────│ ProductPhoto │            │
│  │              │  hasMany     │              │            │
│  └──────────────┘              └──────────────┘            │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│                   Storage Layer                              │
│  ┌──────────────────────────────────────────────────────┐   │
│  │  Laravel Storage (public disk)                       │   │
│  │  /storage/app/public/products/{product_id}/          │   │
│  │    - original/                                       │   │
│  │    - medium/                                         │   │
│  │    - thumbnail/                                      │   │
│  └──────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
```

### Component Interaction Flow

**Upload Flow:**

1. Admin memilih foto melalui form upload
2. ProductPhotoController menerima request dan validasi
3. PhotoService memproses foto:
    - Simpan original
    - Generate thumbnail (300px)
    - Generate medium (800px)
4. ProductPhoto model menyimpan metadata ke database
5. Response dikembalikan dengan preview foto

**Display Flow:**

1. Customer mengakses halaman produk
2. ProductController load product dengan eager loading photos
3. View menampilkan primary photo sebagai main image
4. Thumbnail photos lainnya ditampilkan sebagai gallery
5. JavaScript handle click untuk switch main image

## Components and Interfaces

### 1. ProductPhoto Model

**File:** `app/Models/ProductPhoto.php`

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

    protected $casts = [
        'is_primary' => 'boolean',
        'sort_order' => 'integer',
        'file_size' => 'integer'
    ];

    // Relationships
    public function product(): BelongsTo;

    // Accessors
    public function getOriginalUrlAttribute(): string;
    public function getMediumUrlAttribute(): string;
    public function getThumbnailUrlAttribute(): string;

    // Scopes
    public function scopePrimary($query);
    public function scopeOrdered($query);
}
```

### 2. Product Model Extension

**File:** `app/Models/Product.php` (update existing)

```php
// Add to existing Product model
public function photos(): HasMany
{
    return $this->hasMany(ProductPhoto::class)->orderBy('sort_order');
}

public function primaryPhoto(): HasOne
{
    return $this->hasOne(ProductPhoto::class)->where('is_primary', true);
}

public function getPrimaryPhotoUrlAttribute(): ?string
{
    return $this->primaryPhoto?->medium_url;
}
```

### 3. PhotoService

**File:** `app/Services/PhotoService.php`

```php
class PhotoService
{
    /**
     * Upload and process photo
     *
     * @param UploadedFile $file
     * @param int $productId
     * @return ProductPhoto
     */
    public function uploadPhoto(UploadedFile $file, int $productId): ProductPhoto;

    /**
     * Generate thumbnails for photo
     *
     * @param string $originalPath
     * @param int $productId
     * @return array ['medium' => string, 'thumbnail' => string]
     */
    public function generateThumbnails(string $originalPath, int $productId): array;

    /**
     * Delete photo and all its versions
     *
     * @param ProductPhoto $photo
     * @return bool
     */
    public function deletePhoto(ProductPhoto $photo): bool;

    /**
     * Set photo as primary
     *
     * @param ProductPhoto $photo
     * @return bool
     */
    public function setPrimaryPhoto(ProductPhoto $photo): bool;

    /**
     * Validate uploaded file
     *
     * @param UploadedFile $file
     * @return bool
     */
    private function validatePhoto(UploadedFile $file): bool;
}
```

### 4. ProductPhotoController

**File:** `app/Http/Controllers/Admin/ProductPhotoController.php`

```php
class ProductPhotoController extends Controller
{
    /**
     * Store new photo(s)
     * POST /admin/products/{product}/photos
     */
    public function store(Request $request, Product $product): RedirectResponse;

    /**
     * Delete photo
     * DELETE /admin/products/{product}/photos/{photo}
     */
    public function destroy(Product $product, ProductPhoto $photo): RedirectResponse;

    /**
     * Set photo as primary
     * POST /admin/products/{product}/photos/{photo}/set-primary
     */
    public function setPrimary(Product $product, ProductPhoto $photo): RedirectResponse;

    /**
     * Update photo order
     * POST /admin/products/{product}/photos/reorder
     */
    public function reorder(Request $request, Product $product): JsonResponse;
}
```

### 5. Frontend Components

**Admin Photo Gallery Component:**

-   Drag & drop upload area
-   Multiple file selection
-   Photo preview grid
-   Primary photo indicator
-   Delete and set primary buttons
-   Sortable photo order

**Customer Photo Display:**

-   Main photo display area
-   Thumbnail gallery
-   Click to switch main photo
-   Zoom on hover (optional)
-   Placeholder for products without photos

## Data Models

### ProductPhoto Table Schema

```sql
CREATE TABLE product_photos (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    product_id BIGINT UNSIGNED NOT NULL,
    filename VARCHAR(255) NOT NULL,
    original_path VARCHAR(500) NOT NULL,
    medium_path VARCHAR(500) NOT NULL,
    thumbnail_path VARCHAR(500) NOT NULL,
    is_primary BOOLEAN DEFAULT FALSE,
    sort_order INT DEFAULT 0,
    file_size INT UNSIGNED,
    mime_type VARCHAR(50),
    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_product_primary (product_id, is_primary),
    INDEX idx_product_order (product_id, sort_order)
);
```

### File Storage Structure

```
storage/app/public/products/
├── {product_id}/
│   ├── original/
│   │   ├── {filename}.jpg
│   │   └── {filename}.png
│   ├── medium/
│   │   ├── {filename}.jpg
│   │   └── {filename}.png
│   └── thumbnail/
│       ├── {filename}.jpg
│       └── {filename}.png
```

### Photo Metadata

```php
[
    'id' => 1,
    'product_id' => 5,
    'filename' => 'product-photo-1638234567.jpg',
    'original_path' => 'products/5/original/product-photo-1638234567.jpg',
    'medium_path' => 'products/5/medium/product-photo-1638234567.jpg',
    'thumbnail_path' => 'products/5/thumbnail/product-photo-1638234567.jpg',
    'is_primary' => true,
    'sort_order' => 0,
    'file_size' => 2048576, // bytes
    'mime_type' => 'image/jpeg',
    'created_at' => '2024-12-01 10:30:00',
    'updated_at' => '2024-12-01 10:30:00'
]
```

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

### Property 1: File validation

_For any_ uploaded file, the system should accept it only if it has a valid image format (JPG, JPEG, PNG, GIF) and file size does not exceed 5MB
**Validates: Requirements 1.2, 1.3**

### Property 2: Photo storage and database consistency

_For any_ valid photo upload, if the photo is saved to storage, then a corresponding database record must be created with correct paths
**Validates: Requirements 1.4**

### Property 3: Photo display completeness

_For any_ product with photos, all photos associated with that product should be displayed in the admin gallery
**Validates: Requirements 2.1**

### Property 4: Primary photo uniqueness invariant

_For any_ product, at most one photo can have is_primary = true at any given time
**Validates: Requirements 3.2**

### Property 5: Single photo auto-primary

_For any_ product with exactly one photo, that photo should automatically have is_primary = true
**Validates: Requirements 3.3**

### Property 6: Primary photo reassignment on deletion

_For any_ product where the primary photo is deleted and other photos exist, one of the remaining photos should automatically become primary
**Validates: Requirements 3.4**

### Property 7: Complete photo deletion

_For any_ photo deletion, both the storage files (original, medium, thumbnail) and the database record must be removed
**Validates: Requirements 4.2, 4.3**

### Property 8: Primary photo display on product list

_For any_ product with photos, the product list page should display the photo marked as is_primary = true
**Validates: Requirements 5.1**

### Property 9: Thumbnail generation with size constraints

_For any_ uploaded photo, the system should generate thumbnail (max 300px width) and medium (max 800px width) versions
**Validates: Requirements 6.1, 6.2**

### Property 10: Original photo preservation

_For any_ uploaded photo, the original file should be stored unchanged in the original directory
**Validates: Requirements 6.3**

### Property 11: Aspect ratio preservation

_For any_ photo resize operation, the aspect ratio of the resized image should match the aspect ratio of the original image
**Validates: Requirements 6.4**

### Property 12: File size optimization

_For any_ resized photo version (thumbnail or medium), the file size should be smaller than or equal to the original file size
**Validates: Requirements 6.5**

### Property 13: Individual validation in batch upload

_For any_ batch upload with multiple files, each file should be validated independently, and validation failure of one file should not prevent processing of other valid files
**Validates: Requirements 7.2, 7.4**

### Property 14: Batch upload completeness

_For any_ batch upload containing N valid files, all N files should be successfully stored and have database records created
**Validates: Requirements 7.3**

### Property 15: Transaction consistency on upload failure

_For any_ photo upload that fails, no database record should be created for that photo
**Validates: Requirements 8.2**

### Property 16: Transaction consistency on deletion failure

_For any_ photo deletion that fails, the database record should remain unchanged
**Validates: Requirements 8.3**

### Property 17: Graceful degradation for thumbnail errors

_For any_ photo upload where thumbnail generation fails, the original photo should still be saved and the error should be logged
**Validates: Requirements 8.4**

## Error Handling

### Validation Errors

**File Type Validation:**

-   Reject files that are not JPG, JPEG, PNG, or GIF
-   Return clear error message: "File harus berupa gambar dengan format JPG, JPEG, PNG, atau GIF"

**File Size Validation:**

-   Reject files larger than 5MB
-   Return clear error message: "Ukuran file tidak boleh melebihi 5MB"

**Product Validation:**

-   Verify product exists before allowing photo upload
-   Return 404 if product not found

### Storage Errors

**Disk Space:**

-   Check available disk space before upload
-   Return error: "Ruang penyimpanan tidak cukup. Silakan hubungi administrator"

**Permission Errors:**

-   Handle file permission issues gracefully
-   Log error and return: "Terjadi kesalahan saat menyimpan foto. Silakan coba lagi"

**File Write Failures:**

-   Rollback database transaction if file write fails
-   Clean up any partially written files
-   Return error: "Gagal menyimpan foto. Silakan coba lagi"

### Image Processing Errors

**Invalid Image Data:**

-   Detect corrupted image files during processing
-   Return error: "File gambar rusak atau tidak valid"

**Thumbnail Generation Failure:**

-   Save original photo even if thumbnail generation fails
-   Log error for admin review
-   Continue with upload process
-   Display warning: "Foto berhasil diupload tetapi thumbnail gagal dibuat"

**Memory Limit:**

-   Handle large images that exceed PHP memory limit
-   Return error: "Gambar terlalu besar untuk diproses. Silakan gunakan gambar yang lebih kecil"

### Database Errors

**Foreign Key Constraint:**

-   Prevent orphaned photos if product is deleted (CASCADE)
-   Handle gracefully if product is deleted during upload

**Duplicate Prevention:**

-   Use transactions to prevent race conditions
-   Ensure primary photo uniqueness with database constraints

**Connection Errors:**

-   Retry database operations once on connection failure
-   Return error if retry fails: "Terjadi kesalahan database. Silakan coba lagi"

### Batch Upload Error Handling

**Partial Success:**

-   Process all valid files even if some fail
-   Return detailed report:
    -   Success count
    -   Failed files with specific error messages
    -   List of successfully uploaded photos

**Example Response:**

```json
{
    "success": true,
    "message": "3 dari 5 foto berhasil diupload",
    "uploaded": [
        { "filename": "photo1.jpg", "id": 123 },
        { "filename": "photo2.jpg", "id": 124 },
        { "filename": "photo3.jpg", "id": 125 }
    ],
    "failed": [
        { "filename": "photo4.bmp", "error": "Format file tidak didukung" },
        { "filename": "photo5.jpg", "error": "Ukuran file melebihi 5MB" }
    ]
}
```

## Testing Strategy

### Unit Testing

Unit tests akan fokus pada komponen individual dan edge cases spesifik:

**PhotoService Tests:**

-   Test upload single valid photo
-   Test upload with invalid format
-   Test upload with oversized file
-   Test thumbnail generation
-   Test aspect ratio calculation
-   Test file deletion
-   Test set primary photo
-   Test handling of corrupted images

**ProductPhotoController Tests:**

-   Test store endpoint with valid data
-   Test store endpoint with validation errors
-   Test destroy endpoint
-   Test setPrimary endpoint
-   Test reorder endpoint
-   Test authorization (admin only)

**Model Tests:**

-   Test ProductPhoto relationships
-   Test scopes (primary, ordered)
-   Test accessors for URLs
-   Test cascade deletion

**Integration Tests:**

-   Test complete upload flow from request to storage
-   Test photo display on product pages
-   Test batch upload with mixed valid/invalid files
-   Test primary photo switching

### Property-Based Testing

Property-based tests akan memverifikasi universal properties menggunakan **PHPUnit with Eris** (PHP property-based testing library).

**Configuration:**

-   Minimum 100 iterations per property test
-   Each test tagged with format: `@property Feature: product-photo-upload, Property {number}: {property_text}`

**Property Tests to Implement:**

1. **File Validation Property** - Generate random files with various formats and sizes, verify only valid ones pass
2. **Storage-Database Consistency** - Upload random valid photos, verify storage and DB are in sync
3. **Primary Photo Uniqueness** - Generate random photo operations, verify only one primary per product
4. **Aspect Ratio Preservation** - Upload random images, verify resized versions maintain aspect ratio
5. **File Size Optimization** - Upload random images, verify resized versions are smaller
6. **Batch Upload Validation** - Generate random batches of files, verify individual validation
7. **Transaction Consistency** - Simulate random failures, verify no orphaned records

**Test Data Generators:**

-   Random image files (various dimensions, formats, sizes)
-   Random product IDs
-   Random batch sizes (1-20 files)
-   Random failure scenarios (storage errors, permission errors)

### Manual Testing Checklist

-   [ ] Upload single photo to product
-   [ ] Upload multiple photos at once
-   [ ] Set different photos as primary
-   [ ] Delete photos and verify storage cleanup
-   [ ] Test with very large images (>5MB)
-   [ ] Test with invalid file formats
-   [ ] Test with corrupted image files
-   [ ] Verify photos display correctly on product pages
-   [ ] Test drag-and-drop upload
-   [ ] Test photo reordering
-   [ ] Verify placeholder shows for products without photos
-   [ ] Test on different browsers
-   [ ] Test responsive design on mobile

## Implementation Notes

### Technology Stack

**Backend:**

-   Laravel 10+ Storage facade for file management
-   Intervention Image 2.x for image processing
-   Database transactions for consistency

**Frontend:**

-   Blade templates for server-side rendering
-   Alpine.js for interactive components
-   Dropzone.js or FilePond for drag-and-drop upload
-   Sortable.js for photo reordering

### Performance Considerations

**Image Processing:**

-   Process images asynchronously using Laravel Queues for large uploads
-   Use image optimization libraries (jpegoptim, optipng) for better compression
-   Consider lazy loading for product galleries

**Database:**

-   Index on (product_id, is_primary) for fast primary photo lookup
-   Index on (product_id, sort_order) for ordered photo retrieval
-   Use eager loading to prevent N+1 queries

**Storage:**

-   Use CDN for serving images in production
-   Implement image caching headers
-   Consider using Laravel's responsive images feature

### Security Considerations

**File Upload Security:**

-   Validate MIME type on server-side (not just extension)
-   Sanitize filenames to prevent directory traversal
-   Store files outside web root and serve through controller
-   Implement rate limiting on upload endpoints

**Access Control:**

-   Only authenticated admins can upload/delete photos
-   Verify product ownership if multi-tenant
-   Use Laravel policies for authorization

**XSS Prevention:**

-   Escape all user-generated content
-   Use Content-Security-Policy headers
-   Validate and sanitize filenames before display

### Migration Strategy

**For Existing Products:**

-   Create migration to add product_photos table
-   If products have existing 'image' field, create migration script to:
    1. Copy existing images to new structure
    2. Create ProductPhoto records
    3. Set as primary photo
    4. Optionally keep old 'image' field for backward compatibility

**Rollback Plan:**

-   Keep old 'image' field during transition period
-   Provide artisan command to rollback to single image system
-   Document migration process for team

### Future Enhancements

-   Video support for product media
-   360-degree product views
-   AI-powered image tagging and search
-   Automatic background removal
-   Watermark support
-   Bulk photo import from ZIP files
-   Photo editing tools (crop, rotate, filters)
-   Integration with external image services (Cloudinary, Imgix)
