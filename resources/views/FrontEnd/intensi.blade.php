    
  @extends('layouts.home')
  @section('content')

  <section class="main">
    <div class="row">
      <div class="col-md-8">
        <h5>Pendaftaran</h5>
        <p>Intensi Misa.</p>

        <form action="{{ route('intensi.store') }}" method="POST" enctype="multipart/form-data" id="form">
            @csrf

            <div class="form-group mb-4">
                <label for="create_nama_lengkap">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="create_nama_lengkap" class="form-control" required>
            </div>

            <div class="form-group mb-4">
                <label for="create_no_telepon">No Telpon / Handphone</label>
                <input type="text" name="no_telepon" id="create_no_telepon" class="form-control" required>
            </div>

            <div class="form-group mb-4">
                <label for="create_gereja">Gereja</label>
                <select name="gereja" id="create_gereja" class="form-control" required>
                    <option value="Intensi Misa">Intensi Misa</option>
                    <option value="Misa Pernikahan">Misa Pernikahan</option>
                    <option value="Misa Arwah">Misa Arwah</option>
                    <option value="Misa Syukur">Misa Syukur</option>
                    <option value="Misa Lain Lain">Misa Lain Lain</option>
                </select>
            </div>

            <div class="form-group mb-4">
                <label for="create_keterangan_intensi">Keterangan Intensi</label>
                <textarea name="keterangan_intensi" id="create_keterangan_intensi" class="form-control" required></textarea>
            </div>

            <div class="form-group mb-4">
                <label for="create_tanggal_mulai">Tanggal Pembacaan Mulai</label>
                <input type="date" name="tanggal_mulai" id="create_tanggal_mulai" class="form-control" required>
            </div>

            <div class="form-group mb-4">
                <label for="create_tanggal_akhir">Tanggal Pembacaan Akhir</label>
                <input type="date" name="tanggal_akhir" id="create_tanggal_akhir" class="form-control" required>
            </div>

            <div class="form-group mb-4">
                <label for="create_misa">Misa</label>
                <select name="misa" id="create_misa" class="form-control" required>
                    <option value="Misa Harian Pagi">Misa Harian Pagi</option>
                    <option value="Misa Harian Jumat Siang">Misa Harian Jumat Siang</option>
                    <option value="Misa Harian Jumat Sore">Misa Harian Jumat Sore</option>
                    <option value="Misa Mingguan Sabtu Sore">Misa Mingguan Sabtu Sore</option>
                    <option value="Misa Mingguan Jam 06:30">Misa Mingguan Jam 06:30</option>
                    <option value="Misa Mingguan Jam 08:30">Misa Mingguan Jam 08:30</option>
                    <option value="Misa Mingguan Jam 10:30">Misa Mingguan Jam 10:30</option>
                    <option value="Misa Mingguan Jam 17:30">Misa Mingguan Jam 17:30</option>
                </select>
            </div>

            <div class="form-group mb-4">
                <label for="create_jumlah_donasi">Jumlah Donasi</label>
                <input type="text" name="jumlah_donasi" id="create_jumlah_donasi" class="form-control" required>
            </div>

            <div class="form-group mb-4">
                <label for="create_bukti_transfer">Bukti Transfer</label>
                <input type="file" name="bukti_transfer" id="create_bukti_transfer" class="form-control" required>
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

