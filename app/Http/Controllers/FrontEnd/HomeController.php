<?php

namespace App\Http\Controllers\FrontEnd;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\RuangRapat;
use App\Models\IntensiMisa;
use App\Models\Prasarana;
use App\Models\Gema;
use App\Models\Jadwal;

class HomeController extends Controller
{

    public function Rapat()
    {   
        return view('FrontEnd.rapat')->with([
        ]);
    }

    public function rapatstore(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'    => 'required|string|max:255',
            'no_telepon'      => 'required|string|max:50',
            'jabatan'         => 'required|string|max:255',
            'ruang_rapat'     => 'required|string|max:255',
            'check_in'        => 'required|date',
            'time_check_in'   => 'required',
            'check_out'       => 'required|date',
            'time_check_out'  => 'required',
            'status'          => 'nullable|string|max:50',
        ]);

        RuangRapat::create($validated);

        return back()->with('success', 'Data rapat berhasil disimpan.');
    }

    public function Intensi()
    {   
        return view('FrontEnd.intensi')->with([
        ]);
    }

    public function intensistore(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'       => 'required|string|max:255',
            'no_telepon'         => 'required|string|max:50',
            'gereja'             => 'required|string|max:255',
            'keterangan_intensi' => 'required|string',
            'tanggal_mulai'      => 'required|date',
            'tanggal_akhir'      => 'required|date|after_or_equal:tanggal_mulai',
            'misa'               => 'required|string|max:255',
            'jumlah_donasi'      => 'required|numeric',
            'bukti_transfer'     => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Handle file upload
        $buktiFile = null;
        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $buktiFile = time() . '_bukti_' . rand(1,50) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $buktiFile);
        }

        // Simpan ke database
        IntensiMisa::create([
            'nama_lengkap'       => $validated['nama_lengkap'],
            'no_telepon'         => $validated['no_telepon'],
            'gereja'             => $validated['gereja'],
            'keterangan_intensi' => $validated['keterangan_intensi'],
            'tanggal_mulai'      => $validated['tanggal_mulai'],
            'tanggal_akhir'      => $validated['tanggal_akhir'],
            'misa'               => $validated['misa'],
            'jumlah_donasi'      => $validated['jumlah_donasi'],
            'bukti_transfer'     => $buktiFile,
            'status'             => null,
        ]);

        return back()->with('success', 'Intensi misa berhasil disimpan.');
    }

    public function Prasarana()
    {   
        return view('FrontEnd.prasarana')->with([
        ]);
    }

    public function prasaranastore(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'      => 'required|string|max:255',
            'no_telepon'        => 'required|string|max:50',
            'sarana_prasarana'  => 'required|string|max:255',
            'tanggal_mulai'     => 'required|date',
            'tanggal_akhir'     => 'required|date|after_or_equal:tanggal_mulai',
            'jumlah_transfer'   => 'required|numeric',
            'bukti_transfer'    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $buktiFile = null;
        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $buktiFile = time() . '_bukti_' . rand(1, 50) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $buktiFile);
        }

        Prasarana::create([
            'nama_lengkap'      => $validated['nama_lengkap'],
            'no_telepon'        => $validated['no_telepon'],
            'sarana_prasarana'  => $validated['sarana_prasarana'],
            'tanggal_mulai'     => $validated['tanggal_mulai'],
            'tanggal_akhir'     => $validated['tanggal_akhir'],
            'jumlah_transfer'   => $validated['jumlah_transfer'],
            'bukti_transfer'    => $buktiFile,
            'status'            => null, // default jika tidak dikirim
        ]);

        return back()->with('success', 'Pengajuan prasarana berhasil dikirim.');
    }

    public function Gema()
    {   
        return view('FrontEnd.gema')->with([
        ]);
    }
    
    public function gemastore(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'     => 'required|string|max:255',
            'no_telepon'       => 'required|string|max:50',
            'iklan'            => 'required|string|max:255',
            'sample_gambar'    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'keterangan'       => 'nullable|string',
            'tanggal_mulai'    => 'required|date',
            'tanggal_akhir'    => 'required|date|after_or_equal:tanggal_mulai',
            'jumlah_transfer'  => 'required|numeric',
            'bukti_transfer'   => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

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

        Gema::create([
            'nama_lengkap'     => $validated['nama_lengkap'],
            'no_telepon'       => $validated['no_telepon'],
            'iklan'            => $validated['iklan'],
            'sample_gambar'    => $sampleFile,
            'keterangan'       => $validated['keterangan'] ?? null,
            'tanggal_mulai'    => $validated['tanggal_mulai'],
            'tanggal_akhir'    => $validated['tanggal_akhir'],
            'jumlah_transfer'  => $validated['jumlah_transfer'],
            'bukti_transfer'   => $buktiFile,
            'status'           => null,
        ]);

        return back()->with('success', 'Data iklan GEMA berhasil dikirim.');
    }

        public function Jadwal()
    {   
        return view('FrontEnd.jadwal')->with([
        ]);
    }

    public function jadwalstore(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'        => 'required|string|max:255',
            'tanggal_pengumuman'  => 'required|date',
            'attachment'          => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:2048',
            'keterangan'          => 'nullable|string|max:1000',
        ]);

        $attachmentFile = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentFile = time() . '_jadwal_' . rand(1, 50) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $attachmentFile);
        }

        $jadwal = Jadwal::create([
            'nama_lengkap'        => $validated['nama_lengkap'],
            'tanggal_pengumuman'  => $validated['tanggal_pengumuman'],
            'attachment'          => $attachmentFile,
            'keterangan'          => $validated['keterangan'] ?? null,
            'status'              => null, // default null jika tidak dikirim
        ]);

        return back()->with('success', 'Jadwal pengumuman berhasil disimpan.');
    }
}
