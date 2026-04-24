<?php

namespace App\Http\Controllers;

use App\Models\VendorProfile;
use Illuminate\Http\Request;

class VendorRegistrationController extends Controller
{
    public function create()
    {
        if (auth()->user()->vendorProfile) {
            return redirect()->route('vendor.dashboard');
        }

        return view('vendor.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'shop_name' => 'required|string|max:255|unique:vendor_profiles,shop_name',
            'description' => 'nullable|string|max:2000',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
        ]);

        $user = auth()->user();

        if ($user->vendorProfile) {
            return back()->with('error', 'You already have a vendor application.');
        }

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('vendors/logos', 'public');
        }

        $user->update(['role' => 'vendor']);

        VendorProfile::create([
            'user_id' => $user->id,
            'shop_name' => $validated['shop_name'],
            'description' => $validated['description'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'country' => $validated['country'] ?? null,
            'logo' => $logoPath,
            'status' => 'pending',
        ]);

        return redirect()->route('vendor.pending')
            ->with('success', 'Vendor application submitted! Please wait for admin approval.');
    }
}
