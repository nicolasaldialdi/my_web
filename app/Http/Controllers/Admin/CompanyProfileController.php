<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyProfileController extends Controller
{
    public function index()
    {
        $profile = CompanyProfile::firstOrCreate(
            ['id' => 1],
            [
                'company_name' => 'PO. 27 Trans',
                'tagline'      => 'Melayani Perjalanan Antar Kota & Wisata Nyaman Terpercaya',
                'about'        => 'Perusahaan otobus layanan transportasi penumpang antarkota dan pariwisata.',
                'status_note'  => null,
            ]
        );

        return view('admin.company-profile.index', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = CompanyProfile::firstOrCreate(['id' => 1]);

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'tagline'      => ['nullable', 'string', 'max:255'],
            'about'        => ['nullable', 'string'],
            'vision'       => ['nullable', 'string'],
            'mission'      => ['nullable', 'string'],
            'address'      => ['nullable', 'string', 'max:500'],
            'phone'        => ['nullable', 'string', 'max:100'],
            'email'        => ['nullable', 'email', 'max:255'],
            'logo'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            if ($profile->logo && Storage::disk('public')->exists($profile->logo)) {
                Storage::disk('public')->delete($profile->logo);
            }
            $validated['logo'] = $request->file('logo')->store('company', 'public');
        }

        $profile->update($validated);

        return redirect()->route('admin.company-profile.index')
            ->with('success', 'Profil perusahaan PO. 27 Trans berhasil diperbarui.');
    }
}