# Design Document

## Overview

Dokumen ini menjelaskan desain solusi untuk memperbaiki navigasi stok yang tidak berfungsi di admin panel. Masalah utama adalah link "Stok" di sidebar tidak memiliki href yang valid, sehingga tidak dapat diklik. Solusi akan mencakup perbaikan link navigasi, konsistensi routing, dan peningkatan user experience untuk semua fitur terkait stok.

## Architecture

### Current State

-   Backend: Controller dan Service sudah lengkap dan berfungsi
-   Routes: Semua route stok sudah terdefinisi dengan benar
-   Views: Halaman stok sudah ada dan lengkap
-   Problem: Link navigasi di sidebar menggunakan `href="#"` bukan route yang valid

### Target State

-   Semua link navigasi stok akan menggunakan route Laravel yang valid
-   Konsistensi visual untuk active state navigation
-   Feedback visual yang jelas untuk interaksi user
-   Error handling yang robust untuk edge cases

## Components and Interfaces

### 1. Navigation Component (Sidebar)

**Location:** `resources/views/layouts/admin.blade.php`

**Current Implementation:**

```blade
<a href="#" class="flex items-center px-4 py-3 mb-2 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white">
    <svg>...</svg>
    Stok
</a>
```

**Fixed Implementation:**

```blade
<a href="{{ route('admin.stock.index') }}"
   class="flex items-center px-4 py-3 mb-2 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.stock.*') ? 'bg-gray-700 text-white' : '' }}">
    <svg>...</svg>
    Stok
</a>
```

**Changes:**

-   Replace `href="#"` with `route('admin.stock.index')`
-   Add active state detection using `request()->routeIs('admin.stock.*')`
-   Ensure consistent styling with other navigation items

### 2. Dashboard Stock Links

**Location:** `resources/views/admin/dashboard.blade.php`

**Components to verify:**

-   "Lihat Semua →" link in stock overview section
-   "Edit Stok" buttons in stock table
-   Low stock product links

**Implementation:**
All links already use proper Laravel routes, but we'll verify:

```blade
<a href="{{ route('admin.stock.index') }}" class="...">Lihat Semua →</a>
<button onclick="openEditModal(...)" class="...">Edit Stok</button>
```

### 3. Stock Management Page Navigation

**Location:** `resources/views/admin/stock/index.blade.php`

**Sub-navigation buttons:**

-   "Semua Stok" - `route('admin.stock.index')`
-   "Stok Ready" - `route('admin.stock.index', ['filter' => 'ready'])`
-   "Stok Menipis" - `route('admin.stock.low')`

**Implementation verification:**

```blade
<a href="{{ route('admin.stock.index') }}"
   class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold {{ !request('filter') ? 'ring-4 ring-blue-300' : '' }}">
    Semua Stok
</a>
```

### 4. Modal Components

**Edit Stock Modal:**

-   Form action URL generation
-   CSRF token inclusion
-   Proper method spoofing for PATCH requests

**Implementation:**

```javascript
function openEditModal(productId, productName, currentStock) {
    // ... existing code ...
    const form = document.getElementById("editStockForm");
    form.action = `/admin/stock/${productId}/update-manual`;
}
```

## Data Models

No changes to data models required. Existing models are sufficient:

-   `Product` model
-   `StockBatch` model
-   Relationships already defined

##

Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

### Property 1: Navigation link validity

_For any_ navigation link to stock pages, clicking the link should result in a valid HTTP response (200 or 302) and not a 404 error
**Validates: Requirements 1.1, 2.1, 2.2, 2.3**

### Property 2: Active state consistency

_For any_ stock-related page, the corresponding navigation menu item should be marked as active with the correct styling
**Validates: Requirements 3.2**

### Property 3: Route resolution

_For any_ stock route name used in the application, Laravel's `route()` helper should resolve to a valid URL path
**Validates: Requirements 3.4**

### Property 4: Modal form action correctness

_For any_ product ID passed to the edit modal, the form action URL should correctly point to the update endpoint for that specific product
**Validates: Requirements 4.1, 4.3**

### Property 5: Filter parameter preservation

_For any_ filter applied on the stock page, navigating back to the stock index should preserve or correctly reset the filter state
**Validates: Requirements 4.4**

## Error Handling

### Navigation Errors

**404 Not Found:**

-   Scenario: User navigates to non-existent stock route
-   Handling: Laravel's default 404 page or custom error page
-   User feedback: "Halaman tidak ditemukan"

**403 Forbidden:**

-   Scenario: Non-admin user tries to access stock pages
-   Handling: Redirect to login with flash message
-   Middleware: `auth` and `admin` middleware already in place

**500 Server Error:**

-   Scenario: Database connection fails or controller throws exception
-   Handling: Laravel's error handler with logging
-   User feedback: "Terjadi kesalahan. Silakan coba lagi."

### Form Submission Errors

**Validation Errors:**

-   Display inline validation messages
-   Preserve form input values
-   Highlight invalid fields

**Stock Update Errors:**

-   Insufficient stock for reduction
-   Invalid stock values (negative numbers)
-   Database constraint violations

**Implementation:**

```php
try {
    $this->stockService->updateManual($productId, $newStock);
    return redirect()->route('admin.stock.index')
        ->with('success', 'Stok berhasil diperbarui');
} catch (\Exception $e) {
    Log::error('Stock update failed', ['error' => $e->getMessage()]);
    return redirect()->back()
        ->with('error', 'Gagal memperbarui stok. Silakan coba lagi.')
        ->withInput();
}
```

### JavaScript Errors

**Modal Errors:**

-   Element not found
-   Invalid product data
-   Form submission failures

**Implementation:**

```javascript
function openEditModal(productId, productName, currentStock) {
    try {
        const modal = document.getElementById("editStockModal");
        if (!modal) {
            console.error("Modal element not found");
            return;
        }
        // ... rest of implementation
    } catch (error) {
        console.error("Failed to open modal:", error);
        alert("Terjadi kesalahan. Silakan refresh halaman.");
    }
}
```

## Testing Strategy

### Manual Testing

**Navigation Testing:**

1. Click "Stok" link in sidebar from dashboard
2. Verify redirection to stock index page
3. Click "Semua Stok", "Stok Ready", "Stok Menipis" buttons
4. Verify correct filtering and data display
5. Click "Lihat Semua" from dashboard
6. Verify navigation to full stock page

**Visual Testing:**

1. Hover over navigation links
2. Verify cursor changes to pointer
3. Verify hover color changes
4. Check active state styling on stock pages
5. Verify responsive behavior on mobile

**Modal Testing:**

1. Click "Edit Stok" button
2. Verify modal opens with correct product data
3. Submit form with valid data
4. Verify success message and data update
5. Submit form with invalid data
6. Verify error messages display correctly

### Browser Testing

**Cross-browser compatibility:**

-   Chrome (latest)
-   Firefox (latest)
-   Safari (latest)
-   Edge (latest)

**Responsive testing:**

-   Desktop (1920x1080, 1366x768)
-   Tablet (768x1024)
-   Mobile (375x667, 414x896)

### Route Testing

**Unit tests for routes:**

```php
public function test_stock_index_route_exists()
{
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.stock.index'));

    $response->assertStatus(200);
}

public function test_stock_low_route_exists()
{
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.stock.low'));

    $response->assertStatus(200);
}

public function test_stock_update_route_exists()
{
    $product = Product::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->patch(route('admin.stock.updateManual', $product->id), [
            'new_stock' => 100,
        ]);

    $response->assertRedirect(route('admin.stock.index'));
}
```

### Integration Testing

**End-to-end navigation flow:**

1. Login as admin
2. Navigate to dashboard
3. Click stock link
4. Verify stock page loads
5. Click filter buttons
6. Verify filtered data displays
7. Click edit button
8. Submit form
9. Verify update success

**Test implementation:**

```php
public function test_complete_stock_navigation_flow()
{
    $admin = User::factory()->admin()->create();

    // Login
    $this->actingAs($admin);

    // Navigate to dashboard
    $response = $this->get(route('admin.dashboard'));
    $response->assertStatus(200);

    // Click stock link
    $response = $this->get(route('admin.stock.index'));
    $response->assertStatus(200);
    $response->assertSee('Manajemen Stok Produk');

    // Apply filter
    $response = $this->get(route('admin.stock.index', ['filter' => 'ready']));
    $response->assertStatus(200);

    // Navigate to low stock
    $response = $this->get(route('admin.stock.low'));
    $response->assertStatus(200);
}
```

## Implementation Notes

### Priority Fixes

**High Priority:**

1. Fix sidebar "Stok" link href
2. Verify all route names are correct
3. Test navigation flow end-to-end

**Medium Priority:**

1. Ensure active state styling works
2. Verify modal functionality
3. Test filter buttons

**Low Priority:**

1. Optimize hover effects
2. Add loading states
3. Improve error messages

### Backward Compatibility

All changes are additive or corrective:

-   No breaking changes to existing functionality
-   No database migrations required
-   No API changes
-   Existing routes remain unchanged

### Performance Considerations

**Navigation:**

-   No additional database queries
-   Route caching already in place
-   Minimal JavaScript overhead

**Page Load:**

-   Existing eager loading optimizations remain
-   No new N+1 query issues introduced

### Security Considerations

**Authentication:**

-   All routes protected by `auth` middleware
-   Admin routes protected by `admin` middleware
-   CSRF protection on all forms

**Authorization:**

-   Only admin users can access stock pages
-   Stock update actions require admin role
-   No direct database access from frontend

### Accessibility

**Keyboard Navigation:**

-   All links focusable via Tab key
-   Enter key activates links
-   Escape key closes modals

**Screen Readers:**

-   Proper ARIA labels on navigation items
-   Semantic HTML structure
-   Alt text for icons (via SVG titles)

**Visual Indicators:**

-   Clear focus states
-   Sufficient color contrast
-   Hover feedback

## Deployment Checklist

1. ✓ Verify all routes are defined in `routes/web.php`
2. ✓ Test navigation links in development
3. ✓ Clear route cache: `php artisan route:clear`
4. ✓ Clear view cache: `php artisan view:clear`
5. ✓ Test in staging environment
6. ✓ Verify mobile responsiveness
7. ✓ Check browser compatibility
8. ✓ Deploy to production
9. ✓ Monitor error logs
10. ✓ Verify functionality in production
