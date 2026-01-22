<?php

/**
 * IDE Helper for Pest Tests
 * This file helps IDEs understand Pest test context
 */

namespace {
    /**
     * @mixin \Tests\TestCase
     */
    class PestTestContext
    {
        /** @var \App\Models\Product */
        public $product1;
        
        /** @var \App\Models\Product */
        public $product2;
        
        /** @var \App\Services\CartService */
        public $cartService;
    }
}
