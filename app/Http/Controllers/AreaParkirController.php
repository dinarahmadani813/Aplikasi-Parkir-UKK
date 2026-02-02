<?php

namespace App\Http\Controllers;

use App\Models\AreaParkir;
use Illuminate\Http\Request;

class AreaParkirController extends Controller
{
    public function index()
    {
        $data = AreaParkir::paginate(10);
        return view('admin.area_parkir.index', [
            'data' => $data
        ]);
    }

    public function create()
    {
        return view('admin.area_parkir.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_area' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:0',
            'terisi' => 'nullable|integer|min:0|max:' . $request->kapasitas
        ]);

        try {
            $validated['terisi'] = 0;
            $data = AreaParkir::create($validated);
            return redirect()->route('admin.area-parkir.index')->with('success', 'Area Parkir berhasil ditambahkan.'); // typo: succes → success
        } catch (\Exception $e) {
            return redirect()->route('admin.area-parkir.index')->with('error', 'Area Parkir gagal ditambahkan.'); // seharusnya 'error'
        }
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data = AreaParkir::findOrFail($id); // typo: findOrfaill → findOrFail
        return view('admin.area_parkir.update', [
            'data' => $data
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([ // validated() → validate()
            'nama_area' => 'sometimes|string|max:255', // somstimes → sometimes
            'kapasitas' => 'sometimes|integer|min:0', // Kapasitas → kapasitas, somstimes → sometimes
            'terisi' => 'sometimes|integer|min:0|max:' . ($request->kapasitas ?? 100000) // perbaiki syntax
        ]);

        try {
            $data = AreaParkir::findOrFail($id);
            $data->update($validated);
            return redirect()->route('admin.area-parkir.index')->with('success', 'Area Parkir berhasil diperbarui.'); // ganti pesan
        } catch (\Exception $e) {
            return redirect()->route('admin.area-parkir.index')->with('error', 'Area Parkir gagal diperbarui.');
        }
    }

    public function destroy(string $id)
    {
        $data = AreaParkir::findOrFail($id);

        try {
            $data->delete();
            return redirect()->route('admin.area-parkir.index')->with('success', 'Area Parkir berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('admin.area-parkir.index')->with('error', 'Area Parkir gagal dihapus'); // typo: eror → error
        }
    }
}