<?php

namespace App\Http\Controllers;

use App\Models\Preset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PresetController extends Controller
{
    // ================================================
    // PUBLIC - Bisa diakses semua orang (customer)
    // ================================================

    public function index()
    {
        $presets = Preset::all();
        return view('preset', compact('presets'));
    }

    public function show($id)
    {
        $preset = Preset::findOrFail($id);
        return view('detailpreset', compact('preset'));
    }

    public function payment($id)
    {
        $preset = Preset::findOrFail($id);
        return view('pembayaranpreset', compact('preset'));
    }

    // ================================================
    // ADMIN ONLY - Hanya untuk admin yang login
    // (Middleware auth & admin dipasang di routes)
    // ================================================

    public function create()
    {
        return view('tambahpreset');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_preset' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'informasi_preset' => 'required|string',
            'gambar_preset' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $preset = new Preset();
        $preset->nama_preset = $request->nama_preset;
        $preset->harga = $request->harga;
        $preset->informasi_preset = $request->informasi_preset;

        if ($request->hasFile('gambar_preset')) {
            $path = $request->file('gambar_preset')->store('presets', 'public');
            $preset->gambar_preset = $path;
        }

        $preset->save();

        return redirect()->route('preset')->with('success', 'Preset berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $preset = Preset::findOrFail($id);
        return view('editpreset', compact('preset'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_preset' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'informasi_preset' => 'required|string',
            'gambar_preset' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $preset = Preset::findOrFail($id);
        $preset->nama_preset = $request->nama_preset;
        $preset->harga = $request->harga;
        $preset->informasi_preset = $request->informasi_preset;

        if ($request->hasFile('gambar_preset')) {
            if ($preset->gambar_preset) {
                Storage::disk('public')->delete($preset->gambar_preset);
            }
            $path = $request->file('gambar_preset')->store('presets', 'public');
            $preset->gambar_preset = $path;
        }

        $preset->save();

        return redirect()->route('preset')->with('success', 'Preset berhasil diupdate!');
    }

    public function destroy($id)
    {
        $preset = Preset::findOrFail($id);
        
        if ($preset->gambar_preset) {
            Storage::disk('public')->delete($preset->gambar_preset);
        }
        
        $preset->delete();

        return redirect()->route('preset')->with('success', 'Preset berhasil dihapus!');
    }
}