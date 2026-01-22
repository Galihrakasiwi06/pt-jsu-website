<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductPhoto;
use App\Services\PhotoService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ProductPhotoController extends Controller
{
    protected $photoService;
    
    public function __construct(PhotoService $photoService)
    {
        $this->photoService = $photoService;
    }
    
    /**
     * Store new photo(s)
     * POST /admin/products/{product}/photos
     */
    public function store(Request $request, Product $product): RedirectResponse
    {
        try {
            $request->validate([
                'photos' => 'required|array',
                'photos.*' => 'required|image|mimes:jpeg,jpg,png,gif|max:5120', // 5MB
            ], [
                'photos.required' => 'Silakan pilih minimal satu foto',
                'photos.*.image' => 'File harus berupa gambar',
                'photos.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau GIF',
                'photos.*.max' => 'Ukuran foto tidak boleh melebihi 5MB',
            ]);
            
            $uploaded = [];
            $failed = [];
            
            foreach ($request->file('photos') as $file) {
                try {
                    $photo = $this->photoService->uploadPhoto($file, $product->id);
                    $uploaded[] = [
                        'filename' => $file->getClientOriginalName(),
                        'id' => $photo->id
                    ];
                } catch (\Exception $e) {
                    $failed[] = [
                        'filename' => $file->getClientOriginalName(),
                        'error' => $e->getMessage()
                    ];
                }
            }
            
            // Prepare flash messages
            if (count($uploaded) > 0) {
                $message = count($uploaded) . ' foto berhasil diupload';
                if (count($failed) > 0) {
                    $message .= ', ' . count($failed) . ' foto gagal';
                }
                
                return redirect()
                    ->back()
                    ->with('success', $message)
                    ->with('uploaded', $uploaded)
                    ->with('failed', $failed);
            } else {
                return redirect()
                    ->back()
                    ->with('error', 'Semua foto gagal diupload')
                    ->with('failed', $failed);
            }
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput();
                
        } catch (\Exception $e) {
            Log::error('Photo upload failed', [
                'product_id' => $product->id,
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);
            
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan saat upload foto: ' . $e->getMessage());
        }
    }
    
    /**
     * Delete photo
     * DELETE /admin/products/{product}/photos/{photo}
     */
    public function destroy(Product $product, ProductPhoto $photo): RedirectResponse
    {
        try {
            // Verify photo belongs to product
            if ($photo->product_id !== $product->id) {
                return redirect()
                    ->back()
                    ->with('error', 'Foto tidak ditemukan');
            }
            
            $this->photoService->deletePhoto($photo);
            
            return redirect()
                ->back()
                ->with('success', 'Foto berhasil dihapus');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus foto: ' . $e->getMessage());
        }
    }
    
    /**
     * Set photo as primary
     * POST /admin/products/{product}/photos/{photo}/set-primary
     */
    public function setPrimary(Product $product, ProductPhoto $photo): RedirectResponse
    {
        try {
            // Verify photo belongs to product
            if ($photo->product_id !== $product->id) {
                return redirect()
                    ->back()
                    ->with('error', 'Foto tidak ditemukan');
            }
            
            $this->photoService->setPrimaryPhoto($photo);
            
            return redirect()
                ->back()
                ->with('success', 'Foto utama berhasil diubah');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal mengubah foto utama: ' . $e->getMessage());
        }
    }
    
    /**
     * Update photo order
     * POST /admin/products/{product}/photos/reorder
     */
    public function reorder(Request $request, Product $product): JsonResponse
    {
        $request->validate([
            'photos' => 'required|array',
            'photos.*.id' => 'required|exists:product_photos,id',
            'photos.*.sort_order' => 'required|integer|min:0',
        ]);
        
        try {
            foreach ($request->photos as $photoData) {
                ProductPhoto::where('id', $photoData['id'])
                    ->where('product_id', $product->id)
                    ->update(['sort_order' => $photoData['sort_order']]);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Urutan foto berhasil diubah'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah urutan foto: ' . $e->getMessage()
            ], 500);
        }
    }
}
