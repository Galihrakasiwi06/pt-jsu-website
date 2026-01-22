

<?php $__env->startSection('title', 'Keranjang Belanja'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Keranjang Belanja</h1>

    <?php if(session('success')): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
        <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>

    <?php if(count($cartItems) > 0): ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <!-- Desktop View -->
                <div class="hidden md:block">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Produk</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Kemasan</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Harga</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Jumlah</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Subtotal</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <?php
                                            $product = \App\Models\Product::find($item['product_id']);
                                            $primaryPhoto = $product ? $product->primaryPhoto : null;
                                        ?>
                                        <div class="w-16 h-16 rounded overflow-hidden mr-4 flex-shrink-0">
                                            <?php if($primaryPhoto): ?>
                                                <img src="<?php echo e($primaryPhoto->thumbnail_url); ?>" alt="<?php echo e($item['name']); ?>" class="w-full h-full object-cover">
                                            <?php else: ?>
                                                <div class="bg-gradient-to-r from-green-500 to-green-600 w-full h-full flex items-center justify-center">
                                                    <span class="text-white font-bold text-sm"><?php echo e($item['code']); ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900"><?php echo e($item['name']); ?></p>
                                            <p class="text-sm text-gray-500"><?php echo e($item['code']); ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-700"><?php echo e($item['package_size']); ?></td>
                                <td class="px-6 py-4 text-gray-700">Rp <?php echo e(number_format($item['price'], 0, ',', '.')); ?></td>
                                <td class="px-6 py-4">
                                    <form action="<?php echo e(route('cart.update', $key)); ?>" method="POST" class="flex items-center space-x-2">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <input type="number" name="quantity" value="<?php echo e($item['quantity']); ?>" min="1" class="w-20 px-2 py-1 border border-gray-300 rounded focus:ring-2 focus:ring-green-500">
                                        <button type="submit" class="text-green-600 hover:text-green-700">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-4 font-semibold text-gray-900">Rp <?php echo e(number_format($item['subtotal'], 0, ',', '.')); ?></td>
                                <td class="px-6 py-4">
                                    <form action="<?php echo e(route('cart.remove', $key)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="text-red-600 hover:text-red-700">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile View -->
                <div class="md:hidden divide-y divide-gray-200">
                    <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-4">
                        <div class="flex items-start space-x-4 mb-4">
                            <?php
                                $product = \App\Models\Product::find($item['product_id']);
                                $primaryPhoto = $product ? $product->primaryPhoto : null;
                            ?>
                            <div class="w-20 h-20 rounded overflow-hidden flex-shrink-0">
                                <?php if($primaryPhoto): ?>
                                    <img src="<?php echo e($primaryPhoto->thumbnail_url); ?>" alt="<?php echo e($item['name']); ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="bg-gradient-to-r from-green-500 to-green-600 w-full h-full flex items-center justify-center">
                                        <span class="text-white font-bold"><?php echo e($item['code']); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-medium text-gray-900"><?php echo e($item['name']); ?></h3>
                                <p class="text-sm text-gray-500 mt-1">Kemasan: <?php echo e($item['package_size']); ?></p>
                                <p class="text-sm text-gray-700 mt-1">Rp <?php echo e(number_format($item['price'], 0, ',', '.')); ?> / kg</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <form action="<?php echo e(route('cart.update', $key)); ?>" method="POST" class="flex items-center space-x-2">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <input type="number" name="quantity" value="<?php echo e($item['quantity']); ?>" min="1" class="w-20 px-2 py-1 border border-gray-300 rounded">
                                <button type="submit" class="text-green-600 text-sm">Update</button>
                            </form>
                            
                            <div class="text-right">
                                <p class="text-sm text-gray-500">Subtotal</p>
                                <p class="font-bold text-gray-900">Rp <?php echo e(number_format($item['subtotal'], 0, ',', '.')); ?></p>
                            </div>
                        </div>
                        
                        <form action="<?php echo e(route('cart.remove', $key)); ?>" method="POST" class="mt-3">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="text-red-600 text-sm hover:text-red-700">Hapus</button>
                        </form>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- Clear Cart Button -->
            <div class="mt-4">
                <form action="<?php echo e(route('cart.clear')); ?>" method="POST" onsubmit="return confirm('Yakin ingin mengosongkan keranjang?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">
                        Kosongkan Keranjang
                    </button>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Ringkasan Pesanan</h2>
                
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-gray-700">
                        <span>Total Item</span>
                        <span class="font-medium"><?php echo e($cartCount); ?> kg</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Subtotal</span>
                        <span class="font-medium">Rp <?php echo e(number_format($cartTotal, 0, ',', '.')); ?></span>
                    </div>
                </div>

                <div class="border-t pt-4 mb-6">
                    <div class="flex justify-between text-lg font-bold text-gray-900">
                        <span>Total</span>
                        <span>Rp <?php echo e(number_format($cartTotal, 0, ',', '.')); ?></span>
                    </div>
                </div>

                <?php
                    // Check stock availability for all items
                    $stockIssues = [];
                    foreach($cartItems as $key => $item) {
                        $product = \App\Models\Product::find($item['product_id']);
                        if ($product) {
                            $availableStock = $product->total_stock;
                            if ($availableStock < $item['quantity']) {
                                $stockIssues[] = [
                                    'name' => $item['name'],
                                    'available' => $availableStock,
                                    'requested' => $item['quantity']
                                ];
                            }
                        }
                    }
                    $canCheckout = empty($stockIssues);
                ?>

                <?php if($canCheckout): ?>
                    <a href="<?php echo e(route('checkout.index')); ?>" class="block w-full bg-green-600 hover:bg-green-700 text-white text-center font-bold py-3 px-6 rounded-lg transition duration-300 mb-3">
                        Lanjut ke Checkout
                    </a>
                <?php else: ?>
                    <button disabled class="block w-full bg-gray-400 text-white text-center font-bold py-3 px-6 rounded-lg cursor-not-allowed mb-3">
                        Checkout Tidak Tersedia
                    </button>
                    
                    <!-- Stock Warning -->
                    <div class="mb-3 bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-red-600 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                            </svg>
                            <div class="text-sm text-red-700">
                                <p class="font-semibold mb-2">Stok Tidak Mencukupi:</p>
                                <ul class="list-disc list-inside space-y-1">
                                    <?php $__currentLoopData = $stockIssues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $issue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($issue['name']); ?>: Tersedia <?php echo e($issue['available']); ?> kg, Anda pesan <?php echo e($issue['requested']); ?> kg</li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                                <p class="mt-2 font-semibold">Silakan kurangi jumlah atau hapus produk dari keranjang.</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <a href="<?php echo e(route('products.index')); ?>" class="block w-full bg-gray-100 hover:bg-gray-200 text-gray-700 text-center font-medium py-3 px-6 rounded-lg transition duration-300">
                    Lanjut Belanja
                </a>

                <!-- Info -->
                <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm text-blue-700">
                        <strong>Catatan:</strong> Harga dapat berubah sewaktu-waktu. Pastikan untuk melakukan checkout segera.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <?php else: ?>
    <!-- Empty Cart -->
    <div class="text-center py-16">
        <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        <h3 class="mt-4 text-xl font-medium text-gray-900">Keranjang Belanja Kosong</h3>
        <p class="mt-2 text-gray-500">Belum ada produk di keranjang Anda.</p>
        <div class="mt-6">
            <a href="<?php echo e(route('products.index')); ?>" class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg transition duration-300">
                Mulai Belanja
            </a>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pt-jsu\resources\views/cart/index.blade.php ENDPATH**/ ?>