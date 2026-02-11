<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CheckoutController extends Controller
{
    private function clearExpiredLockedCart(): void
    {
        $locked = session('cart_locked');
        $expiresAt = is_array($locked) ? ($locked['expires_at'] ?? null) : null;
        if ($expiresAt && $expiresAt <= now()->timestamp) {
            session()->forget('cart_locked');
        }
    }

    /**
     * Display the checkout page
     */
    public function index(Request $request)
    {
        // Clear expired locked cart if needed
        $this->clearExpiredLockedCart();

        // Get cart items from session or request
        $cartItems = session('cart', []);
        
        // If cart is empty, redirect to products page
        if (empty($cartItems)) {
            return redirect()->route('products.all')->with('message', 'Your cart is empty. Please add some products first.');
        }
        
        // Calculate totals
        $subtotal = 0;
        $cartProducts = [];
        $cartProductIds = [];
        $cartCategories = [];
        
        foreach ($cartItems as $item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                $itemTotal = $product->price * $item['quantity'];
                $subtotal += $itemTotal;
                
                $cartProducts[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'size' => $item['size'] ?? null,
                    'total' => $itemTotal
                ];

                $cartProductIds[] = $product->id;
                if (!empty($product->category)) {
                    $cartCategories[] = $product->category;
                }
            }
        }
        
        $shipping = $subtotal >= 50000 ? 0 : 5000; // Free shipping over 50,000 TZS
        $tax = $subtotal * 0.18; // 18% VAT
        $total = $subtotal + $shipping + $tax;
        
        // Suggested products: pick 4 from same categories, exclude cart items
        $suggestedProducts = collect();
        if (!empty($cartCategories)) {
            $suggestedProducts = Product::where('is_active', true)
                ->whereIn('category', array_unique($cartCategories))
                ->whereNotIn('id', $cartProductIds)
                ->inRandomOrder()
                ->take(4)
                ->get();
        }

        // If fewer than 4, top up with random active products not in cart and not already suggested
        if ($suggestedProducts->count() < 4) {
            $additional = Product::where('is_active', true)
                ->whereNotIn('id', array_merge($cartProductIds, $suggestedProducts->pluck('id')->all()))
                ->inRandomOrder()
                ->take(4 - $suggestedProducts->count())
                ->get();
            $suggestedProducts = $suggestedProducts->merge($additional);
        }

        return view('checkout.index', compact('cartProducts', 'subtotal', 'shipping', 'tax', 'total', 'suggestedProducts'));
    }
    
    /**
     * Add product to cart
     */
    public function addToCart(Request $request)
    {
        // Clear expired locked cart if needed
        $this->clearExpiredLockedCart();

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'size' => 'nullable|string'
        ]);
        
        $cart = session('cart', []);
        $productId = $request->product_id;
        $size = $request->size;
        
        // Create a unique key for product + size combination
        $cartKey = $productId . '_' . ($size ?? 'default');
        
        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $request->quantity;
        } else {
            $cart[$cartKey] = [
                'product_id' => $productId,
                'quantity' => $request->quantity,
                'size' => $size
            ];
        }
        
        session(['cart' => $cart]);
        
        return response()->json([
            'success' => true,
            'message' => 'Product added to cart successfully!',
            'cart_count' => count($cart),
            // Return per-item quantity for client badges
            'product_id' => $productId,
            'size' => $size ?? 'default',
            'item_quantity' => $cart[$cartKey]['quantity'],
        ]);
    }
    
    /**
     * Update cart item quantity
     */
    public function updateCart(Request $request)
    {
        // Clear expired locked cart if needed
        $this->clearExpiredLockedCart();

        $request->validate([
            'cart_key' => 'required|string',
            'quantity' => 'required|integer|min:0'
        ]);
        
        $cart = session('cart', []);
        $cartKey = $request->cart_key;
        
        if ($request->quantity == 0) {
            unset($cart[$cartKey]);
        } else {
            if (isset($cart[$cartKey])) {
                $cart[$cartKey]['quantity'] = $request->quantity;
            }
        }
        
        session(['cart' => $cart]);
        
        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully!',
            'cart_count' => count($cart)
        ]);
    }
    
    /**
     * Remove item from cart
     */
    public function removeFromCart(Request $request)
    {
        // Clear expired locked cart if needed
        $this->clearExpiredLockedCart();

        $request->validate([
            'cart_key' => 'required|string'
        ]);
        
        $cart = session('cart', []);
        unset($cart[$request->cart_key]);
        session(['cart' => $cart]);
        
        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart!',
            'cart_count' => count($cart)
        ]);
    }
    
    /**
     * Process checkout (placeholder for payment integration)
     */
    public function process(Request $request)
    {
        // Clear expired locked cart if needed
        $this->clearExpiredLockedCart();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'payment_method' => 'required|in:whatsapp,bank_transfer,mobile_money'
        ]);
        
        // Get cart items
        $cartItems = session('cart', []);
        
        if (empty($cartItems)) {
            return redirect()->route('checkout.index')->with('error', 'Your cart is empty.');
        }
        
        // Here you would typically:
        // 1. Create an order record in the database
        // 2. Process payment
        // 3. Send confirmation emails
        // 4. Clear the cart
        
        // For now, we'll just clear the cart and show success
        session()->forget('cart');
        // Also clear locked cart if present
        session()->forget('cart_locked');

        return redirect()->route('checkout.success')->with('success', 'Order placed successfully! We will contact you shortly.');
    }

    /**
     * Lock current cart for 3 minutes, separating future items
     */
    public function lock(Request $request)
    {
        // Clear expired locked cart if needed
        $this->clearExpiredLockedCart();

        $cartItems = session('cart', []);
        if (!empty($cartItems)) {
            $batchId = 'batch_' . now()->timestamp;
            session([
                'cart_locked' => [
                    'id' => $batchId,
                    'items' => $cartItems,
                    'expires_at' => now()->addMinutes(3)->timestamp,
                ]
            ]);
            // Clear active cart; new additions start a fresh batch
            session(['cart' => []]);
        }

        return response()->json([
            'success' => true,
            'expires_in_seconds' => 180,
        ]);
    }

    /**
     * Show checkout success page
     */
    public function success()
    {
        return view('checkout.success');
    }
}