<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display admin dashboard.
     */
    public function dashboard()
    {
        $totalProducts = Product::count();
        $lowStockProducts = Product::where('stock', '<', 10)->count();
        $activeProducts = Product::where('is_active', true)->count();
        $avgPrice = Product::avg('price');
        $totalCategories = Category::count();

        // Calculate sales for the last 7 days
        $salesDates = [];
        $salesTotals = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $formattedDate = $date->format('Y-m-d');
            $displayDate = $date->format('d M');
            
            $total = \App\Models\Order::where('status', '!=', 'cancelled')
                ->whereDate('created_at', $formattedDate)
                ->sum('total_amount');
                
            $salesDates[] = $displayDate;
            $salesTotals[] = (float) $total;
        }

        return view('admin.dashboard', [
            'totalProducts' => $totalProducts,
            'lowStockProducts' => $lowStockProducts,
            'activeProducts' => $activeProducts,
            'avgPrice' => $avgPrice,
            'totalCategories' => $totalCategories,
            'salesDates' => $salesDates,
            'salesTotals' => $salesTotals,
        ]);
    }

    /**
     * Display list of products.
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($subQuery) use ($q) {
                $subQuery->where('name', 'like', "%{$q}%")
                         ->orWhere('sku', 'like', "%{$q}%");
            });
        }

        $products = $query->paginate(15);
            
        $totalCatalog = Product::count();
        $lowStock = Product::where('stock', '<', 10)->count();
        $avgPrice = Product::avg('price');
        $activeCategories = Category::count();

        return view('admin.products.index', [
            'products' => $products,
            'totalCatalog' => $totalCatalog,
            'lowStock' => $lowStock,
            'avgPrice' => $avgPrice,
            'activeCategories' => $activeCategories,
        ]);
    }

    /**
     * Show create product form.
     */
    public function create()
    {
        $categories = Category::all();

        return view('admin.products.create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store new product.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|unique:products',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'boolean',
            'tags' => 'nullable|string',
        ]);

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . Str::slug($validated['name']) . '.' . $file->getClientOriginalExtension();
            $imagePath = $file->storeAs('products', $fileName, 'public');
        }

        $product = Product::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'sku' => $validated['sku'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'category_id' => $validated['category_id'],
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
            'tags' => $validated['tags'],
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully!');
    }

    /**
     * Show edit product form.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('admin.products.edit', [
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    /**
     * Update product.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|unique:products,sku,' . $product->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'boolean',
            'tags' => 'nullable|string',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . Str::slug($validated['name']) . '.' . $file->getClientOriginalExtension();
            $imagePath = $file->storeAs('products', $fileName, 'public');
            $product->image_path = $imagePath;
        }

        $product->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'sku' => $validated['sku'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'category_id' => $validated['category_id'],
            'is_active' => $request->boolean('is_active', true),
            'tags' => $validated['tags'],
        ]);

        // Save image path if updated
        if ($request->hasFile('image')) {
            $product->save();
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    /**
     * Delete product.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }
}
