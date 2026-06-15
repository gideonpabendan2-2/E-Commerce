<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(Request $request)
    {
        $query = Order::query();

        // Search or filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($subQuery) use ($q) {
                $subQuery->where('order_number', 'like', "%{$q}%")
                         ->orWhere('customer_name', 'like', "%{$q}%")
                         ->orWhere('customer_email', 'like', "%{$q}%");
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);

        // Stats for cards
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total_amount');

        return view('admin.orders.index', [
            'orders' => $orders,
            'totalOrders' => $totalOrders,
            'pendingOrders' => $pendingOrders,
            'completedOrders' => $completedOrders,
            'totalRevenue' => $totalRevenue,
        ]);
    }

    /**
     * Display the specified order details.
     */
    public function show(Order $order)
    {
        $order->load('items.product');

        return view('admin.orders.show', [
            'order' => $order,
        ]);
    }

    /**
     * Update the order status.
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:pending,processing,completed,cancelled',
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Status pesanan berhasil diperbarui!');
    }

    /**
     * Remove the order from database.
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Pesanan berhasil dihapus!');
    }

    /**
     * Get recent orders for admin notification dropdown (AJAX).
     */
    public function getNotifications()
    {
        $pendingCount = Order::where('status', 'pending')->count();
        $recentOrders = Order::orderBy('created_at', 'desc')->take(5)->get()->map(function ($order) {
            return [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name,
                'total_amount' => number_format($order->total_amount, 2),
                'status' => $order->status,
                'time_ago' => $order->created_at->diffForHumans(),
                'url' => route('admin.orders.show', $order),
            ];
        });

        return response()->json([
            'pending_count' => $pendingCount,
            'recent_orders' => $recentOrders,
        ]);
    }
}
