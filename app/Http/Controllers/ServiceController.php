<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        // Get newest first
        $services = Service::orderBy('created_at', 'desc')->get();
        return view('admin_panel.services', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric'
        ]);

        // Default status is 1 (Active)
        Service::create([
            'name' => $request->name,
            'price' => $request->price,
            'status' => 1 
        ]);

        return back()->with('success', 'Service Added to Menu!');
    }

    /**
     * 🟢 THE FIX: This method was missing
     */
    public function update(Request $request, Service $service)
    {
        // This handles both the Edit Modal and the Status Toggle
        $service->update($request->all());

        return back()->with('success', 'Service Updated Successfully!');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return back()->with('success', 'Service Removed!');
    }
}