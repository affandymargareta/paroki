<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Prasarana;

class AdminPrasaranaController extends Controller
{
    /**
     * Tampilkan semua data
     */
    public function index()
    {
        $prasarana = Prasarana::latest()->get();
        return view('admin.prasarana.table', compact('prasarana'));
    }

    /**
     * Ambil data tunggal untuk modal edit
     */
    public function show($id)
    {
        $item = Prasarana::find($id);
        if (!$item) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }
        return response()->json($item);
    }

    /**
     * Simpan data baru
     */
    public function store(Request $request)
    {
        $buktiFile = null;
        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $buktiFile = time() . '_bukti_' . rand(1, 50) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $buktiFile);
        }

        $prasarana = Prasarana::create([
            'nama_lengkap'    => $request->nama_lengkap,
            'no_telepon'      => $request->no_telepon,
            'sarana_prasarana'=> $request->sarana_prasarana,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_akhir'   => $request->tanggal_akhir,
            'jumlah_transfer' => $request->jumlah_transfer,
            'bukti_transfer'  => $buktiFile,
            'status'          => $request->status,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data berhasil dibuat',
            'data'    => $prasarana,
        ]);
    }

    /**
     * Update data
     */
    public function update(Request $request, $id)
    {
        $prasarana = Prasarana::find($id);
        if (!$prasarana) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }


        $data = $request->only([
            'nama_lengkap', 'no_telepon', 'sarana_prasarana',
            'tanggal_mulai', 'tanggal_akhir', 'jumlah_transfer', 'status'
        ]);

        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $filename = time() . '_bukti_' . rand(1, 50) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $data['bukti_transfer'] = $filename;
        }

        $prasarana->update($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data berhasil diperbarui',
            'data'    => $prasarana,
        ]);
    }

    /**
     * Hapus data
     */
    public function destroy($id)
    {
        $prasarana = Prasarana::find($id);
        if (!$prasarana) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        $prasarana->delete();

        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }
}
