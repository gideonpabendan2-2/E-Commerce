<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Display the landing page with featured products.
     */
    public function index()
    {
        // Get featured/bestselling products
        $bestsellers = Product::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get newest products
        $newest = Product::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // Get categories
        $categories = Category::all();

        // Get cart data from session
        $cart = session()->get('cart', []);
        $cartCount = count($cart);

        return view('shop.landing', [
            'bestsellers' => $bestsellers,
            'newest' => $newest,
            'categories' => $categories,
            'cartCount' => $cartCount,
        ]);
    }

    /**
     * Search for products.
     */
    public function search(Request $request)
    {
        $query = $request->input('q', '');
        $categoryId = $request->input('category_id');
        
        $productsQuery = Product::where('is_active', true);
        
        if (!empty($query)) {
            $productsQuery->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            });
        }
        
        if (!empty($categoryId)) {
            $productsQuery->where('category_id', $categoryId);
        }
        
        $results = $productsQuery->paginate(12);
        
        $categoryName = null;
        if (!empty($categoryId)) {
            $category = Category::find($categoryId);
            if ($category) {
                $categoryName = $category->name;
            }
        }

        $cart = session()->get('cart', []);
        $cartCount = count($cart);

        return view('shop.search', [
            'products' => $results,
            'query' => $query,
            'categoryName' => $categoryName,
            'cartCount' => $cartCount,
        ]);
    }

    /**
     * Display the Help (Bantuan) page.
     */
    public function bantuan()
    {
        $cart = session()->get('cart', []);
        $cartCount = count($cart);

        return view('shop.bantuan', [
            'cartCount' => $cartCount,
        ]);
    }

    /**
     * Display the About (Tentang Kami) page.
     */
    public function about()
    {
        $cart = session()->get('cart', []);
        $cartCount = count($cart);

        return view('shop.about', [
            'cartCount' => $cartCount,
        ]);
    }

    /**
     * Display the product detail page.
     */
    public function show(Product $product)
    {
        if (!$product->is_active) {
            abort(404);
        }

        // Get related products in the same category
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        $cart = session()->get('cart', []);
        $cartCount = count($cart);

        return view('shop.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'cartCount' => $cartCount,
        ]);
    }
}
