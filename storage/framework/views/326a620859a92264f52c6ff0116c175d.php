<?php
    $cartService = app(\App\Services\CartService::class);
    $cartCount = $cartService->getCartCount();
?>

<a href="<?php echo e(route('cart.index')); ?>" class="fixed bottom-6 right-6 bg-cart-yellow hover:bg-yellow-500 text-gray-800 rounded-full p-4 shadow-lg transition-all duration-300 hover:scale-110 z-40">
    <div class="relative">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        <?php if($cartCount > 0): ?>
            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">
                <?php echo e($cartCount); ?>

            </span>
        <?php endif; ?>
    </div>
</a>
<?php /**PATH C:\xampp\htdocs\pt-jsu\resources\views/components/cart-button.blade.php ENDPATH**/ ?>