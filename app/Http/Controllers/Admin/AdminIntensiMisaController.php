<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\IntensiMisa;

class AdminIntensiMisaController extends Controller
{
    /**
     * Tampilkan semua data
     */
    public function index()
    {
        $intensi = IntensiMisa::latest()->get();
        return view('admin.intensi.table', compact('intensi'));
    }

    /**
     * Ambil data tunggal untuk modal edit
     */
    public function show($id)
    {
        $item = IntensiMisa::find($id);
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
            $buktiFile = time() . '_bukti_' . rand(1,50) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $buktiFile);
        }


        $intensi = IntensiMisa::create([
            'nama_lengkap'       => $request->nama_lengkap,
            'no_telepon'         => $request->no_telepon,
            'gereja'             => $request->gereja,
            'keterangan_intensi' => $request->keterangan_intensi,
            'tanggal_mulai'      => $request->tanggal_mulai,
            'tanggal_akhir'      => $request->tanggal_akhir,
            'misa'               => $request->misa,
            'jumlah_donasi'      => $request->jumlah_donasi,
            'bukti_transfer'     => $buktiFile,
            'status'             => $request->status ?? null,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data berhasil dibuat',
            'data'    => $intensi,
        ]);
    }

    /**
     * Update data
     */
    public function update(Request $request, $id)
    {
        $intensi = IntensiMisa::find($id);
        if (!$intensi) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        $data = $request->only([
            'nama_lengkap', 'no_telepon', 'gereja', 'keterangan_intensi',
            'tanggal_mulai', 'tanggal_akhir', 'misa', 'jumlah_donasi', 'status'
        ]);

        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $filename = time() . '_bukti_' . rand(1,50) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $data['bukti_transfer'] = $filename;
        }

        $intensi->update($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data berhasil diperbarui',
            'data'    => $intensi,
        ]);
    }

    /**
     * Hapus data
     */
    public function destroy($id)
    {
        $intensi = IntensiMisa::find($id);
        if (!$intensi) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        $intensi->delete();

        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }
}
