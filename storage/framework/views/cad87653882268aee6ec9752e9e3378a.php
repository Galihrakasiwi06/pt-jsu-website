

<?php $__env->startSection('title', $product->name); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <nav class="mb-8">
        <ol class="flex items-center space-x-2 text-sm text-gray-600">
            <li><a href="<?php echo e(route('home')); ?>" class="hover:text-green-600">Home</a></li>
            <li><span class="mx-2">/</span></li>
            <li><a href="<?php echo e(route('products.index')); ?>" class="hover:text-green-600">Produk</a></li>
            <li><span class="mx-2">/</span></li>
            <li class="text-gray-900 font-medium"><?php echo e($product->name); ?></li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
        <!-- Product Image/Code -->
        <div>
            <!-- Main Photo Display -->
            <div class="relative w-full rounded-lg shadow-lg overflow-hidden" style="padding-top: 100%;"> <!-- 1:1 Aspect Ratio -->
                <div class="absolute inset-0 flex items-center justify-center bg-gray-100" id="main-photo">
                    <?php if($product->photos->count() > 0): ?>
                        <img src="<?php echo e($product->photos->where('is_primary', true)->first()->medium_url ?? $product->photos->first()->medium_url); ?>" 
                             alt="<?php echo e($product->name); ?>" 
                             class="w-full h-full object-cover"
                             id="main-photo-img">
                    <?php else: ?>
                        <div class="bg-gradient-to-r from-green-500 to-green-600 w-full h-full flex items-center justify-center">
                            <span class="text-white text-6xl font-bold"><?php echo e($product->code); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Thumbnail Gallery -->
            <?php if($product->photos->count() > 1): ?>
            <div class="mt-4 grid grid-cols-4 gap-2">
                <?php $__currentLoopData = $product->photos->unique('original_path'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="relative cursor-pointer rounded-lg overflow-hidden border-2 border-gray-200 hover:border-green-500 transition" 
                     style="padding-top: 100%;"
                     onclick="switchPhoto('<?php echo e($photo->medium_url); ?>')">
                    <div class="absolute inset-0">
                        <img src="<?php echo e($photo->thumbnail_url); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover">
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>
            
            <!-- Stock Info -->
            <div class="mt-6 bg-gray-50 rounded-lg p-4">
                <div class="flex items-center justify-between">
                    <span class="text-gray-700 font-medium">Stok Tersedia:</span>
                    <span class="text-2xl font-bold <?php echo e($totalStock > 100 ? 'text-green-600' : 'text-orange-600'); ?>">
                        <?php echo e($totalStock); ?> kg
                    </span>
                </div>
                <?php if($totalStock < 100): ?>
                <p class="text-sm text-orange-600 mt-2">Stok terbatas! Segera pesan sebelum habis.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Product Details -->
        <div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4"><?php echo e($product->name); ?></h1>
            
            <!-- Category Badge -->
            <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium mb-6">
                <?php echo e(ucwords(str_replace('_', ' ', $product->category))); ?>

            </span>

            <!-- Price -->
            <div class="mb-8">
                <p class="text-gray-600 text-sm mb-1">Harga per kg</p>
                <p class="text-4xl font-bold text-green-600">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></p>
            </div>

            <!-- Specifications -->
            <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Spesifikasi Produk</h3>
                <div class="space-y-3">
                    <div class="flex">
                        <span class="w-40 text-gray-600 font-medium">Kode Produk:</span>
                        <span class="text-gray-900"><?php echo e($product->code); ?></span>
                    </div>
                    <div class="flex">
                        <span class="w-40 text-gray-600 font-medium">Jenis Pakan:</span>
                        <span class="text-gray-900"><?php echo e($product->feed_type); ?></span>
                    </div>
                    <div class="flex">
                        <span class="w-40 text-gray-600 font-medium">Protein Kasar:</span>
                        <span class="text-gray-900"><?php echo e($product->crude_protein); ?></span>
                    </div>
                    <div class="flex">
                        <span class="w-40 text-gray-600 font-medium">Untuk Ternak:</span>
                        <span class="text-gray-900"><?php echo e($product->target_livestock); ?></span>
                    </div>
                    <div class="flex">
                        <span class="w-40 text-gray-600 font-medium">Bentuk:</span>
                        <span class="text-gray-900"><?php echo e($product->form); ?></span>
                    </div>
                </div>
            </div>

            <?php if($product->description): ?>
            <!-- Description -->
            <div class="mb-6">
                <h3 class="text-xl font-bold text-gray-900 mb-3">Deskripsi</h3>
                <p class="text-gray-600 leading-relaxed"><?php echo e($product->description); ?></p>
            </div>
            <?php endif; ?>

            <!-- Package Options -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <h4 class="font-bold text-gray-900 mb-2">Pilihan Kemasan:</h4>
                <div class="flex flex-wrap gap-2">
                    <span class="bg-white border border-blue-300 px-3 py-1 rounded-full text-sm">7 kg</span>
                    <span class="bg-white border border-blue-300 px-3 py-1 rounded-full text-sm">20 kg</span>
                    <span class="bg-white border border-blue-300 px-3 py-1 rounded-full text-sm">40 kg</span>
                    <span class="bg-white border border-blue-300 px-3 py-1 rounded-full text-sm">50 kg</span>
                </div>
            </div>

            <!-- Fermented Feed Warning -->
            <?php if($product->category == 'fermentasi'): ?>
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mb-6">
                <div class="flex">
                    <svg class="w-5 h-5 text-orange-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-orange-700 font-medium">Catatan Pakan Fermentasi</p>
                        <p class="text-sm text-orange-600 mt-1">Isi pakan fermentasi susut: 0.2–0.8 kg</p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Add to Cart Form -->
            <?php if($totalStock > 0): ?>
                <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                    
                    <div>
                        <label for="package_size" class="block text-sm font-medium text-gray-700 mb-2">Pilih Kemasan</label>
                        <select name="package_size" id="package_size" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">-- Pilih Kemasan --</option>
                            <option value="7kg">7 kg</option>
                            <option value="20kg">20 kg</option>
                            <option value="40kg">40 kg</option>
                            <option value="50kg">50 kg</option>
                        </select>
                    </div>

                    <div>
                        <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">Jumlah (kg) - Maks: <?php echo e($totalStock); ?> kg</label>
                        <input type="number" name="quantity" id="quantity" min="1" max="<?php echo e($totalStock); ?>" value="1" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    </div>

                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-6 rounded-lg transition duration-300 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        Tambah ke Keranjang
                    </button>
                </form>
            <?php else: ?>
                <!-- Out of Stock Message -->
                <div class="space-y-4">
                    <div class="bg-red-50 border-2 border-red-200 rounded-lg p-6 text-center">
                        <svg class="w-16 h-16 text-red-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h3 class="text-2xl font-bold text-red-700 mb-2">Stok Habis</h3>
                        <p class="text-red-600 mb-4">Maaf, produk ini sedang tidak tersedia.</p>
                        <p class="text-sm text-gray-600">Silakan hubungi kami untuk informasi ketersediaan stok atau lihat produk lainnya.</p>
                    </div>

                    <button disabled class="w-full bg-gray-400 text-white font-bold py-4 px-6 rounded-lg cursor-not-allowed flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                        </svg>
                        Tidak Dapat Dipesan
                    </button>

                    <a href="<?php echo e(route('contact')); ?>" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-6 rounded-lg transition duration-300 text-center">
                        Hubungi Kami untuk Informasi Stok
                    </a>
                </div>
            <?php endif; ?>

            <!-- Contact for Custom Order -->
            <div class="mt-6 text-center">
                <p class="text-gray-600 text-sm mb-2">Butuh pesanan dalam jumlah besar?</p>
                <a href="<?php echo e(route('contact')); ?>" class="text-green-600 hover:text-green-700 font-medium">
                    Hubungi kami untuk custom order (min. 500 kg) →
                </a>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if($relatedProducts->count() > 0): ?>
    <div class="mt-16">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Produk Terkait</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                <div class="relative w-full" style="padding-top: 100%;"> <!-- 1:1 Aspect Ratio -->
                    <div class="absolute inset-0 flex items-center justify-center overflow-hidden bg-gray-100">
                        <?php if($related->primaryPhoto): ?>
                            <img src="<?php echo e($related->primaryPhoto->thumbnail_url); ?>" alt="<?php echo e($related->name); ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="bg-gradient-to-r from-green-500 to-green-600 w-full h-full flex items-center justify-center">
                                <span class="text-white text-2xl font-bold"><?php echo e($related->code); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2"><?php echo e($related->name); ?></h3>
                    <p class="text-sm text-gray-600 mb-3"><?php echo e($related->crude_protein); ?> Protein</p>
                    <div class="flex justify-between items-center">
                        <span class="text-xl font-bold text-green-600">Rp <?php echo e(number_format($related->price, 0, ',', '.')); ?></span>
                        <a href="<?php echo e(route('products.show', $related->id)); ?>" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm transition duration-300">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function switchPhoto(photoUrl) {
    const mainPhotoImg = document.getElementById('main-photo-img');
    if (mainPhotoImg) {
        mainPhotoImg.src = photoUrl;
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pt-jsu\resources\views/products/show.blade.php ENDPATH**/ ?>