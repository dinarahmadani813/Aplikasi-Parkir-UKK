<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index()
    {
        $data = Kendaraan::paginate(10);
        return view('admin.kendaraan.index', [
            'data' => $data
        ]);
    }

    public function create()
    {
        return view('admin.kendaraan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plat_nomor' => 'required|string|max:20',
            'jenis_kendaraan' => 'required|in:mobil,motor,lainnya',
            'warna' => 'required|string|max:50',
            'pemilik' => 'required|string',
            'id_user' => 'required|exists:users,id',
        ]);

        try {
            $data = Kendaraan::create($validated);
            return redirect()->route('admin.kendaraan.index')->with('success', 'Kendaraan berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('admin.kendaraan.index')->with('error', 'Kendaraan gagal ditambahkan'); // typo: eror → error
        }
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data = Kendaraan::findOrFail($id); // typo: findOrfail → findOrFail
        return view('admin.kendaraan.update', [
            'data' => $data
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'plat_nomor' => 'sometimes|string|max:20',
            'jenis_kendaraan' => 'sometimes|in:mobil,motor,lainnya',
            'warna' => 'sometimes|string|max:50',
            'pemilik' => 'sometimes|string',
            'id_user' => 'sometimes|exists:users,id',
        ]);

        try {
            $data = Kendaraan::findOrFail($id);
            $data->update($validated);
            return redirect()->route('admin.kendaraan.index')->with('success', 'Kendaraan berhasil diperbarui'); // typo: perbarui → diperbarui
        } catch (\Exception $e) {
            return redirect()->route('admin.kendaraan.index')->with('error', 'Kendaraan gagal diperbarui'); // typo: perbarui → diperbarui
        }
    }

    public function destroy(string $id)
    {
        $data = Kendaraan::findOrFail($id);
        try {
            $data->delete();
            return redirect()->route('admin.kendaraan.index')->with('success', 'Kendaraan berhasil dihapus'); // typo: hapus → dihapus
        } catch (\Exception $e) {
            return redirect()->route('admin.kendaraan.index')->with('error', 'Kendaraan gagal dihapus'); // typo: di hapus → dihapus
        }
    }
}