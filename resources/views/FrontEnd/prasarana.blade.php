    
  @extends('layouts.home')
  @section('content')

  <section class="main">
    <div class="row">
      <div class="col-md-9">
        <h5>Pendaftaran</h5>
        <p>Sarana Perasana.</p>

        <form action="{{ route('prasarana.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <div class="form-group mb-4">
              <label for="nama_lengkap">Nama Lengkap</label>
              <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" required>
          </div>

          <div class="form-group mb-4">
              <label for="no_telepon">No Telepon / Handphone</label>
              <input type="text" name="no_telepon" id="no_telepon" class="form-control" required>
          </div>

          <div class="form-group mb-4">
              <label for="sarana_prasarana">Sarana Prasarana Gereja</label>
              <select name="sarana_prasarana" id="sarana_prasarana" class="form-control" required>
                  <option value="" disabled selected>-- Pilih --</option>
                  <option value="Dekorasi">Dekorasi</option>
                  <option value="Peralatan / Perlengkapan">Peralatan / Perlengkapan</option>
              </select>
          </div>

          <div class="form-group mb-4">
              <label for="tanggal_mulai">Tanggal Mulai</label>
              <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" required>
          </div>

          <div class="form-group mb-4">
              <label for="tanggal_akhir">Tanggal Akhir</label>
              <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control" required>
          </div>

          <div class="form-group mb-4">
              <label for="jumlah_transfer">Jumlah Transfer</label>
              <input type="text" name="jumlah_transfer" id="jumlah_transfer" class="form-control" required>
          </div>

          <div class="form-group mb-4">
              <label for="bukti_transfer">Bukti Transfer</label>
              <input type="file" name="bukti_transfer" id="bukti_transfer" class="form-control">
          </div>

          <div class="form-group mb-4">
              <button type="submit" class="btn btn-primary">Kirim</button>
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

