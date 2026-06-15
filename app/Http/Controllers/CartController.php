<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display the shopping cart.
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $products = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if ($product) {
                $products[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $product->price * $quantity,
                ];
                $total += $product->price * $quantity;
            }
        }

        return view('shop.cart', [
            'cartItems' => $products,
            'total' => $total,
            'cartCount' => count($cart),
        ]);
    }

    /**
     * Add item to cart (AJAX).
     */
    public function store(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);

        $product = Product::find($productId);
        if (!$product || !$product->is_active) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        $cart = session()->get('cart', []);
        
        if (isset($cart[$productId])) {
            $cart[$productId] += $quantity;
        } else {
            $cart[$productId] = $quantity;
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart',
            'cartCount' => count($cart),
        ]);
    }

    /**
     * Update cart item quantity (AJAX).
     */
    public function update(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);

        $cart = session()->get('cart', []);

        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $quantity;
        }

        session()->put('cart', $cart);

        // Calculate total
        $total = 0;
        foreach ($cart as $id => $qty) {
            $product = Product::find($id);
            if ($product) {
                $total += $product->price * $qty;
            }
        }

        return response()->json([
            'success' => true,
            'cartCount' => count($cart),
            'total' => number_format($total, 2),
        ]);
    }

    /**
     * Remove item from cart (AJAX).
     */
    public function destroy(Request $request)
    {
        $productId = $request->input('product_id');
        $cart = session()->get('cart', []);

        unset($cart[$productId]);
        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'cartCount' => count($cart),
        ]);
    }

    /**
     * Show the checkout page.
     */
    public function checkoutView()
    {
        $cart = session()->get('cart', []);
        if (count($cart) === 0) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Keranjang belanja Anda kosong.']);
        }

        $products = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = \App\Models\Product::find($productId);
            if ($product) {
                $products[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $product->price * $quantity,
                ];
                $total += $product->price * $quantity;
            }
        }

        $taxRate = floatval(\App\Models\Setting::get('tax_rate', '8')) / 100;
        $calculatedTax = $total * $taxRate;
        $shippingFee = floatval(\App\Models\Setting::get('shipping_fee', '0'));
        $grandTotal = $total + $calculatedTax + $shippingFee;

        return view('shop.checkout', [
            'cartItems' => $products,
            'subtotal' => $total,
            'taxRate' => $taxRate * 100,
            'calculatedTax' => $calculatedTax,
            'shippingFee' => $shippingFee,
            'total' => $grandTotal,
            'cartCount' => count($cart),
        ]);
    }

    /**
     * Process checkout (create order).
     */
    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        if (count($cart) === 0) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Keranjang belanja Anda kosong.']);
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'payment_method' => 'required|string|in:bank_transfer,credit_card,cod,e_wallet',
        ]);

        $products = [];
        $subtotal = 0;

        // Verify stock first
        foreach ($cart as $productId => $quantity) {
            $product = \App\Models\Product::find($productId);
            if (!$product || !$product->is_active) {
                return redirect()->route('cart.index')->withErrors(['cart' => 'Produk tidak ditemukan atau tidak aktif.']);
            }
            if ($product->stock < $quantity) {
                return redirect()->route('cart.index')->withErrors(['cart' => "Stok produk {$product->name} tidak mencukupi."]);
            }
            $products[] = [
                'product' => $product,
                'quantity' => $quantity,
            ];
            $subtotal += $product->price * $quantity;
        }

        $taxRate = floatval(\App\Models\Setting::get('tax_rate', '8')) / 100;
        $calculatedTax = $subtotal * $taxRate;
        $shippingFee = floatval(\App\Models\Setting::get('shipping_fee', '0'));
        $totalAmount = $subtotal + $calculatedTax + $shippingFee;

        // Create the order
        $orderNumber = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
        $order = \App\Models\Order::create([
            'order_number' => $orderNumber,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'shipping_address' => $validated['shipping_address'],
            'payment_method' => $validated['payment_method'],
            'subtotal' => $subtotal,
            'tax' => $calculatedTax,
            'shipping_fee' => $shippingFee,
            'total_amount' => $totalAmount,
            'status' => 'pending',
        ]);

        // Create order items & decrement stock
        foreach ($products as $item) {
            $product = $item['product'];
            $quantity = $item['quantity'];

            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->price,
            ]);

            // Decrement stock
            $product->decrement('stock', $quantity);
        }

        // Clear cart
        session()->forget('cart');

        return redirect()->route('cart.success')
            ->with('success', 'Order processed successfully!')
            ->with('order_number', $orderNumber);
    }

    /**
     * Show checkout success page.
     */
    public function checkoutSuccess()
    {
        return view('shop.checkout-success');
    }
}
