<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display settings form.
     */
    public function index()
    {
        $settings = [
            'shop_name' => Setting::get('shop_name', 'ShopPro'),
            'shop_email' => Setting::get('shop_email', 'support@shoppro.com'),
            'shop_phone' => Setting::get('shop_phone', '+62 812-3456-7890'),
            'shop_address' => Setting::get('shop_address', 'Jl. Sudirman No. 123, Jakarta, Indonesia'),
            'tax_rate' => Setting::get('tax_rate', '8'),
            'shipping_fee' => Setting::get('shipping_fee', '0'),
        ];

        return view('admin.settings.index', [
            'settings' => $settings,
        ]);
    }

    /**
     * Update the settings in database.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'shop_name' => 'required|string|max:255',
            'shop_email' => 'required|email|max:255',
            'shop_phone' => 'required|string|max:50',
            'shop_address' => 'required|string',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'shipping_fee' => 'required|numeric|min:0',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan toko berhasil diperbarui!');
    }
}
