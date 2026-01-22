<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductPhoto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PhotoService
{
    /**
     * Upload and process photo
     * 
     * @param UploadedFile $file
     * @param int $productId
     * @return ProductPhoto
     */
    public function uploadPhoto(UploadedFile $file, int $productId): ProductPhoto
    {
        // Validasi file
        $this->validatePhoto($file);
        
        // Generate unique filename
        $filename = 'product-photo-' . time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
        
        DB::beginTransaction();
        
        try {
            // Simpan original file
            $originalPath = $file->storeAs(
                "products/{$productId}/original",
                $filename,
                'public'
            );
            
            // Generate thumbnails
            $thumbnails = $this->generateThumbnails($originalPath, $productId);
            
            // Cek apakah produk sudah punya primary photo
            $product = Product::findOrFail($productId);
            $hasPrimary = $product->photos()->where('is_primary', true)->exists();
            
            // Buat record ProductPhoto
            $photo = ProductPhoto::create([
                'product_id' => $productId,
                'filename' => $filename,
                'original_path' => $originalPath,
                'medium_path' => $thumbnails['medium'],
                'thumbnail_path' => $thumbnails['thumbnail'],
                'is_primary' => !$hasPrimary, // Set as primary jika belum ada primary
                'sort_order' => $product->photos()->max('sort_order') + 1,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType()
            ]);
            
            DB::commit();
            
            return $photo;
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            // Clean up uploaded files jika ada error
            if (isset($originalPath)) {
                Storage::disk('public')->delete($originalPath);
            }
            if (isset($thumbnails)) {
                Storage::disk('public')->delete($thumbnails['medium']);
                Storage::disk('public')->delete($thumbnails['thumbnail']);
            }
            
            Log::error('Photo upload failed', [
                'product_id' => $productId,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }
    
    /**
     * Validate uploaded file
     * 
     * @param UploadedFile $file
     * @return bool
     * @throws \Exception
     */
    private function validatePhoto(UploadedFile $file): bool
    {
        // Validasi format
        $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw new \Exception('File harus berupa gambar dengan format JPG, JPEG, PNG, atau GIF');
        }
        
        // Validasi ukuran (5MB = 5242880 bytes)
        if ($file->getSize() > 5242880) {
            throw new \Exception('Ukuran file tidak boleh melebihi 5MB');
        }
        
        return true;
    }
    
    /**
     * Generate thumbnails for photo
     * 
     * @param string $originalPath
     * @param int $productId
     * @return array
     */
    public function generateThumbnails(string $originalPath, int $productId): array
    {
        // Check if GD extension is available
        if (!extension_loaded('gd')) {
            Log::warning('GD extension not loaded, using original image for all sizes');
            // Return original path for all sizes if GD not available
            return [
                'medium' => $originalPath,
                'thumbnail' => $originalPath
            ];
        }
        
        try {
            $fullPath = Storage::disk('public')->path($originalPath);
            $filename = basename($originalPath);
            
            // Get image info
            $imageInfo = @getimagesize($fullPath);
            if ($imageInfo === false) {
                throw new \Exception('File gambar tidak valid atau rusak');
            }
            
            $originalWidth = $imageInfo[0];
            $originalHeight = $imageInfo[1];
            $mimeType = $imageInfo['mime'];
            
            // Load image based on type
            $sourceImage = false;
            switch ($mimeType) {
                case 'image/jpeg':
                case 'image/jpg':
                    $sourceImage = @imagecreatefromjpeg($fullPath);
                    break;
                case 'image/png':
                    $sourceImage = @imagecreatefrompng($fullPath);
                    break;
                case 'image/gif':
                    $sourceImage = @imagecreatefromgif($fullPath);
                    break;
                default:
                    throw new \Exception('Format gambar tidak didukung');
            }
            
            if ($sourceImage === false) {
                throw new \Exception('Gagal memproses gambar. File mungkin rusak atau format tidak valid');
            }
            
            // Generate medium version (max 800px width)
            $mediumPath = $this->resizeImage(
                $sourceImage,
                $originalWidth,
                $originalHeight,
                800,
                $filename,
                $productId,
                'medium',
                $mimeType
            );
            
            // Generate thumbnail version (max 300px width)
            $thumbnailPath = $this->resizeImage(
                $sourceImage,
                $originalWidth,
                $originalHeight,
                300,
                $filename,
                $productId,
                'thumbnail',
                $mimeType
            );
            
            // Free memory
            imagedestroy($sourceImage);
            
            return [
                'medium' => $mediumPath,
                'thumbnail' => $thumbnailPath
            ];
            
        } catch (\Exception $e) {
            Log::error('Thumbnail generation failed', [
                'original_path' => $originalPath,
                'error' => $e->getMessage()
            ]);
            
            // Graceful degradation - return original path
            return [
                'medium' => $originalPath,
                'thumbnail' => $originalPath
            ];
        }
    }
    
    /**
     * Resize image maintaining aspect ratio
     * 
     * @param \GdImage $sourceImage
     * @param int $originalWidth
     * @param int $originalHeight
     * @param int $maxWidth
     * @param string $filename
     * @param int $productId
     * @param string $type
     * @param string $mimeType
     * @return string
     */
    private function resizeImage(\GdImage $sourceImage, int $originalWidth, int $originalHeight, int $maxWidth, string $filename, int $productId, string $type, string $mimeType): string
    {
        // Calculate new dimensions maintaining aspect ratio
        if ($originalWidth <= $maxWidth) {
            $newWidth = $originalWidth;
            $newHeight = $originalHeight;
        } else {
            $newWidth = $maxWidth;
            $newHeight = (int) ($originalHeight * ($maxWidth / $originalWidth));
        }
        
        // Create new image
        $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
        
        // Preserve transparency for PNG and GIF
        if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
            imagealphablending($resizedImage, false);
            imagesavealpha($resizedImage, true);
            $transparent = imagecolorallocatealpha($resizedImage, 255, 255, 255, 127);
            imagefilledrectangle($resizedImage, 0, 0, $newWidth, $newHeight, $transparent);
        }
        
        // Resize
        imagecopyresampled(
            $resizedImage,
            $sourceImage,
            0, 0, 0, 0,
            $newWidth,
            $newHeight,
            $originalWidth,
            $originalHeight
        );
        
        // Save resized image
        $resizedPath = "products/{$productId}/{$type}/{$filename}";
        $fullResizedPath = Storage::disk('public')->path($resizedPath);
        
        // Create directory if not exists
        $directory = dirname($fullResizedPath);
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }
        
        // Save based on type with optimization
        switch ($mimeType) {
            case 'image/jpeg':
            case 'image/jpg':
                imagejpeg($resizedImage, $fullResizedPath, 85); // 85% quality
                break;
            case 'image/png':
                imagepng($resizedImage, $fullResizedPath, 8); // Compression level 8
                break;
            case 'image/gif':
                imagegif($resizedImage, $fullResizedPath);
                break;
        }
        
        // Free memory
        imagedestroy($resizedImage);
        
        return $resizedPath;
    }
    
    /**
     * Delete photo and all its versions
     * 
     * @param ProductPhoto $photo
     * @return bool
     */
    public function deletePhoto(ProductPhoto $photo): bool
    {
        DB::beginTransaction();
        
        try {
            // Hapus file original
            if (Storage::disk('public')->exists($photo->original_path)) {
                Storage::disk('public')->delete($photo->original_path);
            }
            
            // Hapus file medium
            if (Storage::disk('public')->exists($photo->medium_path)) {
                Storage::disk('public')->delete($photo->medium_path);
            }
            
            // Hapus file thumbnail
            if (Storage::disk('public')->exists($photo->thumbnail_path)) {
                Storage::disk('public')->delete($photo->thumbnail_path);
            }
            
            // Cek apakah foto yang dihapus adalah primary
            $wasPrimary = $photo->is_primary;
            $productId = $photo->product_id;
            
            // Hapus record dari database
            $photo->delete();
            
            // Jika foto yang dihapus adalah primary, set foto pertama yang tersisa sebagai primary
            if ($wasPrimary) {
                $firstPhoto = ProductPhoto::where('product_id', $productId)
                    ->orderBy('sort_order')
                    ->first();
                    
                if ($firstPhoto) {
                    $firstPhoto->update(['is_primary' => true]);
                }
            }
            
            DB::commit();
            
            return true;
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Photo deletion failed', [
                'photo_id' => $photo->id,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }
    
    /**
     * Set photo as primary
     * 
     * @param ProductPhoto $photo
     * @return bool
     */
    public function setPrimaryPhoto(ProductPhoto $photo): bool
    {
        DB::beginTransaction();
        
        try {
            // Set semua foto produk lain menjadi non-primary
            ProductPhoto::where('product_id', $photo->product_id)
                ->where('id', '!=', $photo->id)
                ->update(['is_primary' => false]);
            
            // Set foto ini sebagai primary
            $photo->update(['is_primary' => true]);
            
            DB::commit();
            
            return true;
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Set primary photo failed', [
                'photo_id' => $photo->id,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }
}
