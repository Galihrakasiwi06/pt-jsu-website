

<?php $__env->startSection('title', 'Home - Pakan Ternak Berkualitas'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Banner -->
<div class="bg-gradient-to-r from-green-600 to-green-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                <?php echo e($companyProfile->company_name ?? 'PT Jaya Satwa Unggul'); ?>

            </h1>
            <p class="text-xl md:text-2xl mb-8">
                Pakan Ternak Berkualitas untuk Produktivitas Maksimal
            </p>
            <a href="<?php echo e(route('products.index')); ?>" class="inline-block bg-cart-yellow hover:bg-yellow-500 text-gray-800 font-bold py-3 px-8 rounded-lg transition duration-300">
                Lihat Produk Kami
            </a>
        </div>
    </div>
</div>

<!-- Company Profile Section -->
<?php if($companyProfile): ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        <!-- Vision -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="flex items-center mb-4">
                <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                <h2 class="text-2xl font-bold text-gray-800">Visi Kami</h2>
            </div>
            <p class="text-gray-600 leading-relaxed"><?php echo e($companyProfile->vision); ?></p>
        </div>

        <!-- Mission -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="flex items-center mb-4">
                <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h2 class="text-2xl font-bold text-gray-800">Misi Kami</h2>
            </div>
            <p class="text-gray-600 leading-relaxed"><?php echo e($companyProfile->mission); ?></p>
        </div>
    </div>

    <!-- History -->
    <div class="mt-12 bg-white rounded-lg shadow-md p-8">
        <div class="flex items-center mb-4">
            <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h2 class="text-2xl font-bold text-gray-800">Sejarah Kami</h2>
        </div>
        <p class="text-gray-600 leading-relaxed"><?php echo e($companyProfile->history); ?></p>
    </div>
</div>
<?php endif; ?>

<!-- Featured Products -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Produk Unggulan</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
        <?php $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
            <!-- Product Image/Code -->
            <div class="relative w-full" style="padding-top: 100%;"> <!-- 1:1 Aspect Ratio -->
                <div class="absolute inset-0 flex items-center justify-center overflow-hidden bg-gray-100">
                    <?php if($product->primaryPhoto): ?>
                        <img src="<?php echo e($product->primaryPhoto->thumbnail_url); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="bg-gradient-to-r from-green-500 to-green-600 w-full h-full flex items-center justify-center">
                            <span class="text-white text-3xl font-bold"><?php echo e($product->code); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Product Info -->
            <div class="p-5">
                <h3 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2"><?php echo e($product->name); ?></h3>
                
                <!-- Specifications -->
                <div class="space-y-1 text-sm text-gray-600 mb-3">
                    <p><strong>Jenis:</strong> <?php echo e($product->feed_type); ?></p>
                    <p><strong>Protein:</strong> <?php echo e($product->crude_protein); ?></p>
                    <p><strong>Untuk:</strong> <?php echo e($product->target_livestock); ?></p>
                </div>

                <!-- Stock Info -->
                <div class="mb-3">
                    <?php
                        $totalStock = $product->total_stock;
                    ?>
                    <?php if($totalStock > 0): ?>
                        <div class="flex items-center text-sm">
                            <svg class="w-4 h-4 mr-1 <?php echo e($totalStock < 10 ? 'text-red-500' : ($totalStock < 50 ? 'text-yellow-500' : 'text-green-500')); ?>" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="<?php echo e($totalStock < 10 ? 'text-red-600 font-semibold' : ($totalStock < 50 ? 'text-yellow-600' : 'text-green-600')); ?>">
                                Stok: <?php echo e(number_format($totalStock)); ?> kg
                            </span>
                        </div>
                    <?php else: ?>
                        <div class="flex items-center text-sm">
                            <svg class="w-4 h-4 mr-1 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-red-600 font-semibold">Stok Habis</span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Price and Action -->
                <div class="flex justify-between items-center mt-4 pt-4 border-t">
                    <div>
                        <p class="text-xs text-gray-500">Harga per kg</p>
                        <span class="text-xl font-bold text-green-600">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></span>
                    </div>
                    <a href="<?php echo e(route('products.show', $product->id)); ?>" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-300 text-sm font-medium">
                        Detail
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="text-center mt-12">
        <a href="<?php echo e(route('products.index')); ?>" class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg transition duration-300">
            Lihat Semua Produk
        </a>
    </div>
</div>

<!-- Company Advantages -->
<div class="bg-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Keunggulan Kami</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <div class="bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Kualitas Terjamin</h3>
                <p class="text-gray-600">Produk berkualitas tinggi dengan standar nutrisi terbaik untuk ternak Anda.</p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <div class="bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Harga Terjangkau</h3>
                <p class="text-gray-600">Harga kompetitif dengan kualitas premium untuk semua kalangan peternak.</p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <div class="bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Pengiriman Cepat</h3>
                <p class="text-gray-600">Layanan pengiriman cepat dan aman ke seluruh wilayah Indonesia.</p>
            </div>
        </div>
    </div>
</div>

<!-- Call to Action -->
<div class="bg-green-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-4">Siap Meningkatkan Produktivitas Ternak Anda?</h2>
        <p class="text-xl mb-8">Hubungi kami sekarang untuk konsultasi gratis!</p>
        <a href="<?php echo e(route('contact')); ?>" class="inline-block bg-cart-yellow hover:bg-yellow-500 text-gray-800 font-bold py-3 px-8 rounded-lg transition duration-300">
            Hubungi Kami
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pt-jsu\resources\views/home.blade.php ENDPATH**/ ?>