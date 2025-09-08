<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jadwal;

class AdminJadwalController extends Controller
{
    /**
     * Tampilkan semua data
     */
    public function index()
    {
        $jadwal = Jadwal::latest()->get();
        return view('admin.jadwal.table', compact('jadwal'));
    }

    /**
     * Ambil data tunggal untuk modal edit
     */
    public function show($id)
    {
        $item = Jadwal::find($id);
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
        // Upload attachment
        $attachmentFile = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentFile = time() . '_jadwal_' . rand(1,50) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $attachmentFile);
        }

        $jadwal = Jadwal::create([
            'nama_lengkap' => $request->nama_lengkap,
            'tanggal_pengumuman'   => $request->tanggal_pengumuman,
            'attachment'   => $attachmentFile,
            'keterangan'   => $request->keterangan,
            'status'       => $request->status,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data berhasil dibuat',
            'data'    => $jadwal,
        ]);
    }

    /**
     * Update data
     */
    public function update(Request $request, $id)
    {
        $jadwal = Jadwal::find($id);
        if (!$jadwal) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        $data = $request->only([
            'nama_lengkap', 'tanggal_pengumuman',  'tanggal_pengumuman',
            'keterangan', 'status'
        ]);

        // Cek file baru untuk attachment
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_jadwal_' . rand(1,50) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $data['attachment'] = $filename;
        }

        $jadwal->update($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data berhasil diperbarui',
            'data'    => $jadwal,
        ]);
    }

    /**
     * Hapus data
     */
    public function destroy($id)
    {
        $jadwal = Jadwal::find($id);

        if (!$jadwal) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        $jadwal->delete();

        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }
}
