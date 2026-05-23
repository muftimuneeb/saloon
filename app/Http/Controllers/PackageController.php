<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Service;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /**
     * Display a listing of the packages.
     */
    public function index()
    {
        $packages = Package::all();
        $services = Service::where('status', 1)->get(); 
        
        // 🟢 FIX: Added 'admin_panel.' prefix to the view path
        return view('admin_panel.packages', compact('packages', 'services'));
    }

    /**
     * Store a newly created package.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'service_ids' => 'required|array',
            'original_price' => 'required|numeric',
            'package_price' => 'required|numeric',
        ]);

        Package::create($request->all());

        return redirect()->back()->with('success', 'New package created successfully!');
    }

    /**
     * Update the specified package.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'service_ids' => 'required|array',
            'original_price' => 'required|numeric',
            'package_price' => 'required|numeric',
        ]);

        $package = Package::findOrFail($id);
        $package->update($request->all());

        return redirect()->back()->with('success', 'Package updated successfully!');
    }

    /**
     * Remove the specified package.
     */
    public function destroy($id)
    {
        $package = Package::findOrFail($id);
        $package->delete();
        
        return redirect()->back()->with('success', 'Package deleted successfully!');
    }
}