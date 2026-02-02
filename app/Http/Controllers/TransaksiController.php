<?php

namespace App\Http\Controllers;

use App\Models\AreaParkir;
use App\Models\Kendaraan;
use App\Models\LogAktivitas;
use App\Models\Tarif;
use App\Models\Transaksi;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $area = $request->query('area', null);
        $data = Transaksi::with(['kendaraan', 'area', 'user', 'tarif']);
        if ($area) {
            $data = $data->where('id_area', $area);
        }
        $data = $data->paginate(10);

        return view('petugas.transaksi.index', [
            'transaksis' => $data
        ]);
    }

    public function create()
    {
        return view('petugas.transaksi.create', [
            'kendaraans' => Kendaraan::all(),
            'tarifs' => Tarif::all(),
            'areas' => AreaParkir::whereColumn('terisi', '<', 'kapasitas')->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kendaraan' => 'required|exists:kendaraans,id',
            'waktu_masuk' => 'nullable|datetime', // typo: detetime → datetime
            'waktu_keluar' => 'nullable|datetime|after:waktu_masuk', // typo: detetime → datetime
            'id_tarif' => 'required|exists:tarifs,id',
            'id_area' => 'required|exists:area__parkirs,id',
            'durasi_jam' => 'nullable|integer|min:0',
            'biaya_total' => 'nullable|decimal:10,0',
            'status' => 'nullable|in:masuk,keluar',
        ]);

        try {
            DB::beginTransaction();

            $area = AreaParkir::findOrFail($validated['id_area']);
            $kendaraan = Kendaraan::findOrFail($validated['id_kendaraan']);

            if ($area->terisi >= $area->kapasitas) {
                return back()
                    ->withInput()
                    ->with('error', 'Area parkir ' . $area->nama_area . ' sudah penuh!');
            }

            $masihParkir = Transaksi::where('id_kendaraan', $validated['id_kendaraan'])
                ->where('status', 'masuk')
                ->exists();

            if ($masihParkir) {
                return back()
                    ->withInput()
                    ->with('error', 'Kendaraan ' . $kendaraan->plat_nomor . ' masih dalam status parkir!');
            }

            Transaksi::create([
                'id_kendaraan' => $validated['id_kendaraan'],
                'id_tarif' => $validated['id_tarif'],
                'id_area' => $validated['id_area'],
                'id_user' => Auth::user()->id,
                'waktu_masuk' => now(),
                'status' => 'masuk',
            ]);

            $area->increment('terisi');

            LogAktivitas::create([
                'id_user' => Auth::user()->id,
                'aktivitas' => 'Kendaraan masuk: ' . $kendaraan->plat_nomor . ' - Area: ' . $area->nama_area,
                'waktu_aktivitas' => now(),
            ]);

            DB::commit();

            return redirect()
                ->route('petugas.transaksi.index')
                ->with('success', 'Kendaraan ' . $kendaraan->plat_nomor . ' berhasil masuk parkir!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('petugas.transaksi.index')->with('error', $e->getMessage());
        }
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $kendaraan = Kendaraan::select(['id', 'plat_nomor', 'jenis_kendaraan', 'warna', 'pemilik'])->get();
        $tarif = Tarif::select(['id', 'jenis_kendaraan', 'harga_per_jam'])->get();
        $area = AreaParkir::select(['id', 'nama_area', 'kapasitas', 'terisi'])->get();
        $user = User::select(['id', 'name'])->get();
        $data = Transaksi::findOrFail($id);
        return view('petugas.transaksi.update', [
            'data' => $data,
            'kendaraan' => $kendaraan,
            'tarif' => $tarif,
            'area' => $area,
            'user' => $user
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'id_kendaraan' => 'sometimes|exists:kendaraans,id',
            'id_tarif' => 'sometimes|exists:tarifs,id',
            'biaya_total' => 'nullable|decimal:10,0',
            'status' => 'sometimes|in:masuk,keluar',
            'id_area' => 'sometimes|exists:area__parkirs,id'
        ]);

        $validated['waktu_keluar'] = now();

        try {
            DB::beginTransaction();

            $transaksi = Transaksi::with('tarif')->findOrFail($id);

            $waktuMasuk = Carbon::parse($transaksi->waktu_masuk);
            $waktuKeluar = Carbon::parse($transaksi->waktu_keluar);

            $durasiJam = ceil($waktuMasuk->diffInMinutes($waktuKeluar) / 60);

            $tarifPerJam = $transaksi->tarif->tarif_per_jam;

            $biayaTotal = $durasiJam * $tarifPerJam;

            $validated['durasi_jam'] = $durasiJam;
            $validated['biaya_total'] = $biayaTotal;
            $validated['status'] = 'keluar';

            $transaksi->update($validated);

            $transaksi->area->decrement('terisi');
            // $transaksi->update($validated); // duplikat, sudah di-update di atas

            $log = LogAktivitas::create([
                'id_user' => Auth::user()->id,
                'aktivitas' => 'Memperbarui transaksi ID ' . $id,
                'waktu_aktivitas' => now()
            ]);

            DB::commit();
            return redirect()->route('petugas.transaksi.index')->with('success', 'Transaksi berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('petugas.transaksi.index')->with('error', 'Transaksi gagal diperbarui.' . $e->getMessage());
        }
    }

    public function destroy(string $id)
    {
        try {
            $data = Transaksi::findOrFail($id);
            $data->area->decrement('terisi'); // typo: area() → area (relationship)
            $data->delete();

            return redirect()->route('petugas.transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('petugas.transaksi.index')->with('error', 'Transaksi gagal dihapus.');
        }
    }

    public function cetakStruk($id)
    {
        $transaksi = Transaksi::with(['kendaraan', 'area', 'tarif'])->findOrFail($id);

        $pdf = Pdf::loadView('petugas.transaksi.struk', compact('transaksi'))->setPaper([0, 0, 226, 350]); // typo: setpaper → setPaper

        return $pdf->stream('struk_transaksi_' . $transaksi->id . '.pdf'); // typo: return$pdf → return $pdf, concat string
    }
}