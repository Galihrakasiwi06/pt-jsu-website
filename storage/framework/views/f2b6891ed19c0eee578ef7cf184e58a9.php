

<?php $__env->startSection('title', 'Pembayaran - ' . $order->order_number); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <?php if($order->payment_method === 'cash'): ?>
        <!-- Cash Payment Info -->
        <div class="text-center">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Cash on Delivery</h1>
            
            <div class="bg-white rounded-lg shadow-md p-8 mb-6">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-orange-100 rounded-full mb-4">
                    <svg class="w-8 h-8 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Pesanan Berhasil Dibuat</h3>
                <p class="text-gray-600 mb-6">Pesanan Anda akan diproses dan pembayaran dilakukan saat barang diterima</p>
                
                <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mb-6">
                    <p class="text-sm text-orange-800">
                        Pesanan Anda telah dikonfirmasi. Tim kami akan segera memproses dan menghubungi Anda untuk pengiriman.
                    </p>
                </div>
                
                <a href="<?php echo e(route('checkout.confirmation', $order->id)); ?>" 
                   class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg transition duration-300">
                    Lihat Invoice
                </a>
            </div>
        </div>
    <?php else: ?>
        <!-- Midtrans Payment Gateway -->
        <div class="text-center">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Pembayaran</h1>
            <p class="text-gray-600 mb-8">Pesanan: <?php echo e($order->order_number); ?> | Total: Rp <?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></p>
            
            <div class="bg-white rounded-lg shadow-md p-8">
                <div id="payment-container">
                    <div id="payment-loading" class="text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-4">
                            <svg class="animate-spin w-8 h-8 text-blue-600" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Memuat Gateway Pembayaran...</h3>
                        <p class="text-gray-600">Mohon tunggu sebentar</p>
                    </div>
                    
                    <div id="payment-processing" class="text-center" style="display: none;">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                            <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Sedang Memproses Pembayaran...</h3>
                        <p class="text-gray-600 mb-6">Silakan selesaikan pembayaran di popup yang muncul</p>
                        
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                            <p class="text-sm text-blue-800">
                                Jika popup tidak muncul, klik tombol "Bayar Sekarang" di bawah ini
                            </p>
                        </div>
                        
                        <button id="pay-button" 
                                class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
                            Bayar Sekarang
                        </button>
                    </div>
                    
                    <div id="payment-error" class="text-center" style="display: none;">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Terjadi Kesalahan</h3>
                        <p class="text-gray-600 mb-6" id="error-message">Tidak dapat memuat gateway pembayaran</p>
                        
                        <div class="space-y-3">
                            <button onclick="retryPayment()" 
                                    class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition duration-300">
                                Coba Lagi
                            </button>
                            <div>
                                <a href="<?php echo e(route('checkout.payment-failed', $order->id)); ?>" 
                                   class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-3 px-8 rounded-lg transition duration-300">
                                    Lihat Opsi Lain
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Simple Instructions -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mt-6">
                <h3 class="text-lg font-bold text-blue-900 mb-3">Petunjuk Pembayaran</h3>
                <div class="space-y-2 text-blue-800">
                    <p>• Pilih metode pembayaran yang Anda inginkan di popup</p>
                    <p>• Ikuti instruksi untuk menyelesaikan pembayaran</p>
                    <p>• Setelah pembayaran berhasil, Anda akan diarahkan ke halaman konfirmasi</p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<?php if($order->payment_method !== 'cash' && $order->snap_token): ?>
<!-- Midtrans Snap JavaScript -->
<script src="https://app.<?php echo e(config('midtrans.is_production') ? 'midtrans' : 'sandbox.midtrans'); ?>.com/snap/snap.js" data-client-key="<?php echo e(config('midtrans.client_key')); ?>"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const snapToken = '<?php echo e($order->snap_token); ?>';
    const orderId = '<?php echo e($order->id); ?>';
    
    console.log('Payment page loaded');
    console.log('Snap token:', snapToken);
    console.log('Snap object available:', typeof snap !== 'undefined');
    
    if (snapToken) {
        // Hide loading, show processing state
        document.getElementById('payment-loading').style.display = 'none';
        document.getElementById('payment-processing').style.display = 'block';
        
        // Auto-open Midtrans popup immediately when page loads
        setTimeout(function() {
            console.log('Auto-opening Midtrans Snap popup...');
            
            if (typeof snap === 'undefined') {
                console.error('Midtrans Snap object not found!');
                showPaymentError('Midtrans Snap tidak tersedia. Silakan refresh halaman.');
                return;
            }
            
            snap.pay(snapToken, {
                onSuccess: function(result) {
                    console.log('Payment success:', result);
                    handlePaymentSuccess(result);
                },
                onPending: function(result) {
                    console.log('Payment pending:', result);
                    handlePaymentPending(result);
                },
                onError: function(result) {
                    console.log('Payment error:', result);
                    handlePaymentError(result);
                },
                onClose: function() {
                    console.log('Payment popup closed');
                    // Keep showing processing state when popup is closed
                    // User can click "Bayar Sekarang" to reopen
                }
            });
        }, 1000); // Wait 1 second for Midtrans script to fully load
        
        // Setup manual pay button as backup
        document.getElementById('pay-button').addEventListener('click', function() {
            this.disabled = true;
            this.innerHTML = 'Memproses...';
            
            snap.pay(snapToken, {
                onSuccess: function(result) {
                    console.log('Payment success:', result);
                    handlePaymentSuccess(result);
                },
                onPending: function(result) {
                    console.log('Payment pending:', result);
                    handlePaymentPending(result);
                },
                onError: function(result) {
                    console.log('Payment error:', result);
                    handlePaymentError(result);
                },
                onClose: function() {
                    console.log('Payment popup closed');
                    // Re-enable button when popup is closed
                    document.getElementById('pay-button').disabled = false;
                    document.getElementById('pay-button').innerHTML = 'Bayar Sekarang';
                }
            });
        });
    } else {
        showPaymentError('Token pembayaran tidak valid');
    }
});

function handlePaymentSuccess(result) {
    // Update payment status
    updatePaymentStatus('paid', result)
        .then(() => {
            // Redirect to confirmation page
            window.location.href = '<?php echo e(route("checkout.confirmation", $order->id)); ?>';
        })
        .catch(error => {
            console.error('Error updating payment status:', error);
            // Still redirect to confirmation, webhook will handle the update
            window.location.href = '<?php echo e(route("checkout.confirmation", $order->id)); ?>';
        });
}

function handlePaymentPending(result) {
    // Update payment status to pending
    updatePaymentStatus('pending', result)
        .then(() => {
            // Redirect to confirmation page with pending status
            window.location.href = '<?php echo e(route("checkout.confirmation", $order->id)); ?>';
        })
        .catch(error => {
            console.error('Error updating payment status:', error);
            // Still redirect to confirmation
            window.location.href = '<?php echo e(route("checkout.confirmation", $order->id)); ?>';
        });
}

function handlePaymentError(result) {
    console.error('Payment failed:', result);
    
    // Update payment status to failed
    updatePaymentStatus('failed', result)
        .then(() => {
            // Redirect to payment failed page
            window.location.href = '<?php echo e(route("checkout.payment-failed", $order->id)); ?>';
        })
        .catch(error => {
            console.error('Error updating payment status:', error);
            // Show error message
            showPaymentError('Pembayaran gagal: ' + (result.status_message || 'Terjadi kesalahan'));
        });
}

function updatePaymentStatus(status, transactionResult) {
    return fetch('<?php echo e(route("checkout.update-payment-status", $order->id)); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
        },
        body: JSON.stringify({
            payment_status: status,
            transaction_result: transactionResult
        })
    })
    .then(response => response.json())
    .then(data => {
        if (!data.success) {
            throw new Error(data.message || 'Failed to update payment status');
        }
        return data;
    });
}

function showPaymentError(message) {
    document.getElementById('payment-loading').style.display = 'none';
    document.getElementById('payment-processing').style.display = 'none';
    document.getElementById('payment-error').style.display = 'block';
    document.getElementById('error-message').textContent = message;
}

function retryPayment() {
    // Reload the page to retry
    window.location.reload();
}
</script>
<?php endif; ?>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pt-jsu\resources\views/checkout/payment.blade.php ENDPATH**/ ?>