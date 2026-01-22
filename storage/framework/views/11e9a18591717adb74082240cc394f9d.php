

<?php $__env->startSection('title', 'Katalog Produk'); ?>

<?php $__env->startSection('content'); ?>
<!-- Page Header -->
<div class="bg-gradient-to-r from-green-600 to-green-800 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold text-center">Katalog Produk</h1>
        <p class="text-center text-xl mt-4">Pakan Ternak Berkualitas untuk Semua Kebutuhan</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Search and Filter -->
    <div class="mb-8">
        <form method="GET" action="<?php echo e(route('products.index')); ?>" class="flex flex-col md:flex-row gap-4">
            <!-- Search -->
            <div class="flex-1">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari produk..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
            </div>

            <!-- Category Filter -->
            <div class="md:w-64">
                <select name="category" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <option value="">Semua Kategori</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>" <?php echo e(request('category') == $key ? 'selected' : ''); ?>>
                            <?php echo e($label); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg transition duration-300 font-medium">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                Cari
            </button>
        </form>
    </div>

    <!-- Product Info Notes -->
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-8">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">
                    <strong>Informasi Penting:</strong> Pembelian minimal per kemasan: 7 kg, 20 kg, 40 kg, 50 kg. 
                    Isi pakan fermentasi susut: 0.2–0.8 kg. Bisa custom konsentrat minimal 500 kg.
                </p>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <?php if($products->count() > 0): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $totalStock = $product->stockBatches->sum('quantity');
                $isOutOfStock = $totalStock == 0;
            ?>
            <div class="bg-white rounded-lg shadow-md overflow-hidden <?php echo e($isOutOfStock ? 'opacity-75' : 'hover:shadow-xl'); ?> transition duration-300 <?php echo e($isOutOfStock ? 'relative' : ''); ?>">
                <!-- Out of Stock Overlay -->
                <?php if($isOutOfStock): ?>
                <div class="absolute top-0 right-0 bg-red-600 text-white px-3 py-1 text-xs font-bold z-10 rounded-bl-lg">
                    STOK HABIS
                </div>
                <?php endif; ?>

                <!-- Product Image/Code -->
                <div class="relative w-full" style="padding-top: 100%;"> <!-- 1:1 Aspect Ratio -->
                    <div class="absolute inset-0 flex items-center justify-center overflow-hidden <?php echo e($isOutOfStock ? 'bg-gray-400' : 'bg-gray-100'); ?>">
                        <?php if($product->primaryPhoto): ?>
                            <img src="<?php echo e($product->primaryPhoto->thumbnail_url); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="bg-gradient-to-r <?php echo e($isOutOfStock ? 'from-gray-400 to-gray-500' : 'from-green-500 to-green-600'); ?> w-full h-full flex items-center justify-center">
                                <span class="text-white text-3xl font-bold"><?php echo e($product->code); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="p-5 <?php echo e($isOutOfStock ? 'bg-gray-50' : ''); ?>">
                    <h3 class="text-lg font-bold <?php echo e($isOutOfStock ? 'text-gray-500' : 'text-gray-800'); ?> mb-2 line-clamp-2"><?php echo e($product->name); ?></h3>
                    
                    <!-- Category Badge -->
                    <span class="inline-block <?php echo e($isOutOfStock ? 'bg-gray-200 text-gray-600' : 'bg-green-100 text-green-800'); ?> text-xs px-2 py-1 rounded-full mb-2">
                        <?php echo e($categories[$product->category] ?? $product->category); ?>

                    </span>

                    <!-- Specifications -->
                    <div class="space-y-1 text-sm <?php echo e($isOutOfStock ? 'text-gray-400' : 'text-gray-600'); ?> mb-3">
                        <p><strong>Jenis:</strong> <?php echo e($product->feed_type); ?></p>
                        <p><strong>Protein:</strong> <?php echo e($product->crude_protein); ?></p>
                        <p><strong>Untuk:</strong> <?php echo e($product->target_livestock); ?></p>
                        <p><strong>Bentuk:</strong> <?php echo e($product->form); ?></p>
                    </div>

                    <!-- Stock Status Badge -->
                    <div class="mb-3">
                        <?php if($totalStock > 0): ?>
                            <?php if($totalStock >= 50): ?>
                                <div class="flex items-center bg-green-50 border border-green-200 rounded px-3 py-2">
                                    <svg class="w-4 h-4 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-sm font-semibold text-green-700">Stok Ready: <?php echo e(number_format($totalStock)); ?> kg</span>
                                </div>
                            <?php else: ?>
                                <div class="flex items-center bg-yellow-50 border border-yellow-200 rounded px-3 py-2">
                                    <svg class="w-4 h-4 mr-2 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-sm font-semibold text-yellow-700">Stok Menipis: <?php echo e(number_format($totalStock)); ?> kg</span>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="flex items-center bg-red-50 border border-red-200 rounded px-3 py-2">
                                <svg class="w-4 h-4 mr-2 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-sm font-semibold text-red-700">Stok Habis</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Fermented Feed Note -->
                    <?php if($product->category == 'fermentasi' && !$isOutOfStock): ?>
                    <div class="bg-orange-50 border border-orange-200 rounded p-2 mb-3">
                        <p class="text-xs text-orange-700">
                            <strong>Catatan:</strong> Isi pakan fermentasi susut: 0.2–0.8 kg
                        </p>
                    </div>
                    <?php endif; ?>

                    <!-- Stock Info -->
                    <?php if($isOutOfStock): ?>
                    <div class="bg-red-50 border border-red-200 rounded p-2 mb-3">
                        <p class="text-xs text-red-700 font-semibold text-center">
                            ⚠️ Produk ini sedang tidak tersedia
                        </p>
                    </div>
                    <?php endif; ?>

                    <!-- Price and Action -->
                    <div class="flex justify-between items-center mt-4 pt-4 border-t <?php echo e($isOutOfStock ? 'border-gray-300' : ''); ?>">
                        <div>
                            <p class="text-xs <?php echo e($isOutOfStock ? 'text-gray-400' : 'text-gray-500'); ?>">Harga per kg</p>
                            <span class="text-xl font-bold <?php echo e($isOutOfStock ? 'text-gray-400' : 'text-green-600'); ?>">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></span>
                        </div>
                        <?php if($isOutOfStock): ?>
                        <button disabled class="bg-gray-400 text-white px-4 py-2 rounded-lg text-sm font-medium cursor-not-allowed opacity-60">
                            Detail
                        </button>
                        <?php else: ?>
                        <a href="<?php echo e(route('products.show', $product->id)); ?>" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-300 text-sm font-medium">
                            Detail
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            <?php echo e($products->links()); ?>

        </div>
    <?php else: ?>
        <!-- No Products Found -->
        <div class="text-center py-16">
            <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
            <h3 class="mt-4 text-xl font-medium text-gray-900">Tidak ada produk ditemukan</h3>
            <p class="mt-2 text-gray-500">Coba ubah filter atau kata kunci pencarian Anda.</p>
            <div class="mt-6">
                <a href="<?php echo e(route('products.index')); ?>" class="inline-block bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg transition duration-300">
                    Lihat Semua Produk
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Custom Concentrate Info -->
<div class="bg-green-600 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-4">Butuh Konsentrat Custom?</h2>
        <p class="text-xl mb-6">Kami menyediakan layanan custom konsentrat dengan minimal pemesanan 500 kg</p>
        <a href="<?php echo e(route('contact')); ?>" class="inline-block bg-cart-yellow hover:bg-yellow-500 text-gray-800 font-bold py-3 px-8 rounded-lg transition duration-300">
            Hubungi Kami
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pt-jsu\resources\views/products/index.blade.php ENDPATH**/ ?>