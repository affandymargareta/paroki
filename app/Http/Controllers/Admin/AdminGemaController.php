<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gema;

class AdminGemaController extends Controller
{
    /**
     * Tampilkan semua data
     */
    public function index()
    {
        $gema = Gema::latest()->get();
        return view('admin.gema.table', compact('gema'));
    }

    /**
     * Ambil data tunggal untuk modal edit
     */
    public function show($id)
    {
        $item = Gema::find($id);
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
        // Upload sample_gambar
        $sampleFile = null;
        if ($request->hasFile('sample_gambar')) {
            $file = $request->file('sample_gambar');
            $sampleFile = time() . '_sample_' . rand(1, 50) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $sampleFile);
        }

        // Upload bukti_transfer
        $buktiFile = null;
        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $buktiFile = time() . '_bukti_' . rand(1, 50) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $buktiFile);
        }


        $gema = Gema::create([
            'nama_lengkap'    => $request->nama_lengkap,
            'no_telepon'      => $request->no_telepon,
            'iklan'           => $request->iklan,
            'sample_gambar'   => $sampleFile,
            'keterangan'      => $request->keterangan,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_akhir'   => $request->tanggal_akhir,
            'jumlah_transfer' => $request->jumlah_transfer,
            'bukti_transfer'  => $buktiFile,
            'status'          => $request->status,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data berhasil dibuat',
            'data'    => $gema,
        ]);
    }

    /**
     * Update data
     */
    public function update(Request $request, $id)
    {
        $gema = Gema::find($id);
        if (!$gema) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        $data = $request->only([
            'nama_lengkap', 'no_telepon', 'iklan', 'keterangan',
            'tanggal_mulai', 'tanggal_akhir', 'jumlah_transfer', 'status'
        ]);

        // Cek file baru untuk sample_gambar
        if ($request->hasFile('sample_gambar')) {
            $file = $request->file('sample_gambar');
            $filename = time() . '_sample_' . rand(1, 50) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $data['sample_gambar'] = $filename;
        }

        // Cek file baru untuk bukti_transfer
        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $filename = time() . '_bukti_' . rand(1, 50) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $data['bukti_transfer'] = $filename;
        }

        $gema->update($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data berhasil diperbarui',
            'data'    => $gema,
        ]);
    }

    /**
     * Hapus data
     */
    public function destroy($id)
    {
        $gema = Gema::find($id);

        if (!$gema) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        $gema->delete();

        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }
}
