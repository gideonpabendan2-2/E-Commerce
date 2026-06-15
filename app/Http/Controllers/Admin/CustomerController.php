<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers.
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'user');

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($subQuery) use ($q) {
                $subQuery->where('name', 'like', "%{$q}%")
                         ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $customers = $query->orderBy('created_at', 'desc')->paginate(15);

        // Map spending and order statistics for each customer based on email matching
        $customers->getCollection()->transform(function ($customer) {
            $customerOrders = Order::where('customer_email', $customer->email)->get();
            $customer->orders_count = $customerOrders->count();
            $customer->total_spent = $customerOrders->where('status', '!=', 'cancelled')->sum('total_amount');
            return $customer;
        });

        // Stats for summary widgets
        $totalCustomers = User::where('role', 'user')->count();
        
        // Active customers: placed at least one order
        $customerEmails = User::where('role', 'user')->pluck('email');
        $activeCustomers = Order::whereIn('customer_email', $customerEmails)->distinct('customer_email')->count();

        return view('admin.customers.index', [
            'customers' => $customers,
            'totalCustomers' => $totalCustomers,
            'activeCustomers' => $activeCustomers,
        ]);
    }

    /**
     * Remove the customer account.
     */
    public function destroy(User $user)
    {
        // Ensure we are deleting a customer user, not an admin
        if ($user->role === 'admin') {
            return redirect()->route('admin.customers.index')
                ->withErrors(['delete' => 'Tidak dapat menghapus akun administrator.']);
        }

        $user->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'Akun pelanggan berhasil dihapus!');
    }
}
