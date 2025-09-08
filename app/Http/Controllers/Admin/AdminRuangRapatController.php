<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RuangRapat;

class AdminRuangRapatController extends Controller
{
    // Menampilkan semua data
    public function index()
    {
        $rapat = RuangRapat::latest()->get();
        return view('admin.rapat.table', compact('rapat'));
    }

    // Menampilkan data tunggal untuk modal edit
    public function show($id)
    {
        $item = RuangRapat::find($id);

        if (!$item) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json($item);
    }

    // Menambahkan data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'    => 'nullable|string|max:255',
            'no_telepon'      => 'nullable|string|max:50',
            'jabatan'         => 'nullable|string|max:255',
            'ruang_rapat'     => 'nullable|string|max:255',
            'check_in'        => 'nullable|date',
            'time_check_in'   => 'nullable',
            'check_out'       => 'nullable|date',
            'time_check_out'  => 'nullable',
            'status'          => 'nullable|string|max:50',
        ]);

        $rapat = RuangRapat::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data berhasil dibuat',
            'data'    => $rapat,
        ]);
    }

    // Update data
    public function update(Request $request, $id)
    {
        $rapat = RuangRapat::find($id);
        if (!$rapat) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'nama_lengkap'    => 'nullable|string|max:255',
            'no_telepon'      => 'nullable|string|max:50',
            'jabatan'         => 'nullable|string|max:255',
            'ruang_rapat'     => 'nullable|string|max:255',
            'check_in'        => 'nullable|date',
            'time_check_in'   => 'nullable',
            'check_out'       => 'nullable|date',
            'time_check_out'  => 'nullable',
            'status'          => 'nullable|string|max:50',
        ]);

        $rapat->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data berhasil diperbarui',
            'data'    => $rapat,
        ]);
    }

    // Hapus data
    public function destroy($id)
    {
        $rapat = RuangRapat::find($id);

        if (!$rapat) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        $rapat->delete();

        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }
}
