    
  @extends('layouts.home')
  @section('content')

  <section class="main">
    <div class="row">
      <div class="col-md-8">
        <h5>Pendaftaran</h5>
        <p>Gema.</p>

        <form action="{{ route('gema.store') }}" method="POST" enctype="multipart/form-data" id="form">
            @csrf

            <div class="form-group mb-4">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" required>
            </div>

            <div class="form-group mb-4">
                <label>No Telepon / Handphone</label>
                <input type="text" name="no_telepon" class="form-control" required>
            </div>

            <div class="form-group mb-4">
                <label>Iklan</label>
                <select name="iklan" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Jenis Iklan --</option>
                    <option value="3 Baris 3 Baris Kalimat Rp. 50.000">3 Baris 3 Baris Kalimat Rp. 50.000</option>
                    <option value="1/4 Halaman Rp. 100.000">1/4 Halaman Rp. 100.000</option>
                    <option value="1/2 Halaman Rp. 200.000">1/2 Halaman Rp. 200.000</option>
                    <option value="1 Halaman Rp. 400.000">1 Halaman Rp. 400.000</option>
                </select>
            </div>

            <div class="form-group mb-4">
                <label>Sample Gambar (Opsional)</label>
                <input type="file" name="sample_gambar" class="form-control">
            </div>

            <div class="form-group mb-4">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control"></textarea>
            </div>

            <div class="form-group mb-4">
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="form-control" required>
            </div>

            <div class="form-group mb-4">
                <label>Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" class="form-control" required>
            </div>

            <div class="form-group mb-4">
                <label>Jumlah Transfer</label>
                <input type="number" name="jumlah_transfer" class="form-control" required>
            </div>

            <div class="form-group mb-4">
                <label>Bukti Transfer</label>
                <input type="file" name="bukti_transfer" class="form-control" required>
            </div>

            <div class="form-group mb-4">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>

      </div>

      <!-- <div class="col-md-6">
        <div class="stat-card">
          <img src="{{ asset('images/paroki.png') }}" alt="Logo Paroki" class="img-fluid">
          <h2>Welcome</h2>
          <p>Paroki Tebet</p>
        </div>
      </div> -->
    </div>
  </section>
  @endsection
  @section('css')
  @endsection
  @section('js')
  @endsection

