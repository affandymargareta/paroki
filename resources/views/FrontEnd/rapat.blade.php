    
  @extends('layouts.home')
  @section('content')

  <section class="main">

    
    <div class="row">
      <div class="col-md-8">
        <h5>Pendaftaran</h5>
        <p>Ruang Rapat.</p>

        <form action="{{ route('rapat.store') }}" method="POST" id="form">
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
                <label for="jabatan">Jabatan</label>
                <select name="jabatan" id="jabatan" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Jabatan --</option>
                    <option value="DPH">DPH</option>
                    <option value="Sekai / SubSeksi / Kategorial">Sekai / SubSeksi / Kategorial</option>
                    <option value="Sekretariat">Sekretariat</option>
                    <option value="Dan Lain Lain">Dan Lain Lain</option>
                </select>
            </div>

            <div class="form-group mb-4">
                <label for="ruang_rapat">Ruang Rapat</label>
                <select name="ruang_rapat" id="ruang_rapat" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Ruang Rapat --</option>
                    <option value="Ruang Rapat PSE">Ruang Rapat PSE</option>
                    <option value="Ruang Rapat Taman Doa">Ruang Rapat Taman Doa</option>
                    <option value="Ruang Rapat Klinik Asisi">Ruang Rapat Klinik Asisi</option>
                </select>
            </div>

            <div class="form-group mb-4">
                <label for="check_in">Check In</label>
                <input type="date" name="check_in" id="check_in" class="form-control" required>
            </div>

            <div class="form-group mb-4">
                <label for="time_check_in">Waktu Check In</label>
                <input type="time" name="time_check_in" id="time_check_in" class="form-control" required>
            </div>

            <div class="form-group mb-4">
                <label for="check_out">Check Out</label>
                <input type="date" name="check_out" id="check_out" class="form-control" required>
            </div>

            <div class="form-group mb-4">
                <label for="time_check_out">Waktu Check Out</label>
                <input type="time" name="time_check_out" id="time_check_out" class="form-control" required>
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

