<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VendorProfile;
use App\Models\Wallet;
use Illuminate\Http\Request;

class AdminVendorController extends Controller
{
    public function index(Request $request)
    {
        $query = VendorProfile::with('user');

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $vendors = $query->latest()->paginate(15);

        return view('admin.vendors.index', compact('vendors'));
    }

    public function show(VendorProfile $vendor)
    {
        $vendor->load(['user', 'products']);

        return view('admin.vendors.show', compact('vendor'));
    }

    public function approve(VendorProfile $vendor)
    {
        $vendor->update([
            'status' => 'approved',
            'approved_at' => now(),
            'rejection_reason' => null,
        ]);

        // Create wallet for the vendor
        Wallet::firstOrCreate(
        ['user_id' => $vendor->user_id],
        ['balance' => 0]
        );

        return back()->with('success', "Vendor \"{$vendor->shop_name}\" has been approved.");
    }

    public function reject(Request $request, VendorProfile $vendor)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $vendor->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', "Vendor \"{$vendor->shop_name}\" has been rejected.");
    }

    public function suspend(VendorProfile $vendor)
    {
        $vendor->update(['status' => 'suspended']);
        $vendor->products()->update(['status' => 'inactive']);

        return back()->with('success', 'Vendor suspended. All products deactivated.');
    }
}
