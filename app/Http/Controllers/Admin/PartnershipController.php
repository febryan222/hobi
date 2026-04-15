<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partnership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnershipController extends Controller
{
    public function index()
    {
        $partnerships = Partnership::orderBy('order')->get();
        return view('admin.partnerships.index', compact('partnerships'));
    }

    public function create()
    {
        return view('admin.partnerships.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:national,international',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);
        
        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('partnerships', 'public');
            $validated['logo'] = $logoPath;
        }
        
        $partnership = Partnership::create($validated);
        
        return redirect()->route('partnerships.index')
            ->with('success', 'Kemitraan berhasil dibuat.');
    }

    public function show(Partnership $partnership)
    {
        return view('admin.partnerships.show', compact('partnership'));
    }

    public function edit(Partnership $partnership)
    {
        return view('admin.partnerships.edit', compact('partnership'));
    }

    public function update(Request $request, Partnership $partnership)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:national,international',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);
        
        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($partnership->logo && Storage::disk('public')->exists($partnership->logo)) {
                Storage::disk('public')->delete($partnership->logo);
            }
            
            $logoPath = $request->file('logo')->store('partnerships', 'public');
            $validated['logo'] = $logoPath;
        }
        
        $partnership->update($validated);
        
        return redirect()->route('partnerships.index')
            ->with('success', 'Kemitraan berhasil diperbarui.');
    }

    public function destroy(Partnership $partnership)
    {
        // Delete logo if exists
        if ($partnership->logo && Storage::disk('public')->exists($partnership->logo)) {
            Storage::disk('public')->delete($partnership->logo);
        }
        
        $partnership->delete();
        
        return redirect()->route('partnerships.index')
            ->with('success', 'Kemitraan berhasil dihapus.');
    }
}