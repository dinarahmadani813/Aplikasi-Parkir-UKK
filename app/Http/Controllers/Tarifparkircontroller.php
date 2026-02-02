<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Models\Tarif;

class TarifParkirController extends Controller // nama class harus PascalCase: Tarifparkircontroller → TarifParkirController
{
    public function index()
    {
        $tarifs = Tarif::paginate(10);
        return view('admin.tarif_parkir.index', [
            'tarifs' => $tarifs
        ]);
    }

    public function create()
    {
        return view('admin.tarif_parkir.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_kendaraan' => 'required|in:mobil,motor,lainnya',
            'tarif_per_jam' => 'required|numeric|min:0',
        ]);

        try {
            $data = Tarif::create($validated);
            return redirect()->route('admin.tarif-parkir.index')->with('success', 'Tarif Parkir berhasil ditambahkan.'); // typo route: admin,tarif → admin.tarif
        } catch (\Exception $e) {
            return redirect()->route('admin.tarif-parkir.index')->with('error', 'Terjadi kesalahan saat menambahkan tarif parkir.'); // errors → error
        }
    }

    public function edit($id)
    {
        $tarif = Tarif::findOrFail($id);
        return view('admin.tarif_parkir.update', [
            'tarifParkir' => $tarif
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'jenis_kendaraan' => 'sometimes|in:mobil,motor,lainnya',
            'tarif_per_jam' => 'sometimes|numeric|min:0'
        ]);

        try {
            $data = Tarif::findOrFail($id);
            $data->update($validated);
            return redirect()->route('admin.tarif-parkir.index')->with('success', 'Tarif parkir berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('admin.tarif-parkir.index')->with('error', 'Terjadi kesalahan saat memperbarui tarif parkir.'); // success → error, typo: kesalaha → kesalahan
        }
    }

    public function destroy($id)
    {
        try {
            $data = Tarif::findOrFail($id);
            $data->delete();
            return redirect()->route('admin.tarif-parkir.index')->with('success', 'Tarif parkir berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.tarif-parkir.index')->with('error', 'Terjadi kesalahan saat menghapus'); // success → error
        }
    }
}