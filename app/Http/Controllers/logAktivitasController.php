<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller // nama class harus PascalCase: logAktivitasController → LogAktivitasController
{
    public function index()
    {
        $data = LogAktivitas::with('user')->paginate(10);
        return view('admin.log_aktivitas.index', [
            'data' => $data
        ]);
    }

    // Method lainnya tidak digunakan, bisa dihapus untuk clean code
    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}