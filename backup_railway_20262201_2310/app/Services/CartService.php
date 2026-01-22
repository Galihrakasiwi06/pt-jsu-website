<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartService
{
    /**
     * Add product to cart.
     */
    public function addToCart(int $productId, int $quantity, string $packageSize): array
    {
        $product = Product::findOrFail($productId);
        
        $cart = Session::get('cart', []);
        
        $cartKey = $productId . '_' . $packageSize;
        
        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
            $cart[$cartKey]['subtotal'] = $cart[$cartKey]['quantity'] * $cart[$cartKey]['price'];
        } else {
            $cart[$cartKey] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'code' => $product->code,
                'price' => $product->price,
                'quantity' => $quantity,
                'package_size' => $packageSize,
                'subtotal' => $product->price * $quantity,
            ];
        }
        
        Session::put('cart', $cart);
        
        return $cart[$cartKey];
    }

    /**
     * Get all cart items with product details.
     */
    public function getCartItems(): array
    {
        return Session::get('cart', []);
    }

    /**
     * Get cart item count.
     */
    public function getCartCount(): int
    {
        $cart = $this->getCartItems();
        $count = 0;
        
        foreach ($cart as $item) {
            $count += $item['quantity'];
        }
        
        return $count;
    }

    /**
     * Calculate cart total.
     */
    public function calculateTotal(): float
    {
        $cart = $this->getCartItems();
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['subtotal'];
        }
        
        return $total;
    }

    /**
     * Update cart item quantity.
     */
    public function updateQuantity(string $cartKey, int $quantity): void
    {
        $cart = Session::get('cart', []);
        
        if (isset($cart[$cartKey])) {
            if ($quantity <= 0) {
                unset($cart[$cartKey]);
            } else {
                $cart[$cartKey]['quantity'] = $quantity;
                $cart[$cartKey]['subtotal'] = $cart[$cartKey]['price'] * $quantity;
            }
            
            Session::put('cart', $cart);
        }
    }

    /**
     * Remove item from cart.
     */
    public function removeItem(string $cartKey): void
    {
        $cart = Session::get('cart', []);
        
        if (isset($cart[$cartKey])) {
            unset($cart[$cartKey]);
            Session::put('cart', $cart);
        }
    }

    /**
     * Clear entire cart.
     */
    public function clearCart(): void
    {
        Session::forget('cart');
    }

    /**
     * Check if cart is empty.
     */
    public function isEmpty(): bool
    {
        $cart = $this->getCartItems();
        return empty($cart);
    }
}
