    
  @extends('layouts.home')
  @section('content')

  <section class="main">

    
    <div class="row">
      <div class="col-md-8">
        <h5>Pendaftaran</h5>
        <p>Jadwal Pengumuman.</p>

        <form action="{{ route('jadwal.store') }}" method="POST" enctype="multipart/form-data" id="form">
            @csrf

            <div class="form-group mb-4">
                <label for="nama_lengkap">Nama Lengkap</label>
                <select name="nama_lengkap" id="nama_lengkap" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Nama --</option>
                    <option value="DPH">DPH</option>
                    <option value="Sekai / SubSeksi / Kategorial">Sekai / SubSeksi / Kategorial</option>
                    <option value="Sekretariat">Sekretariat</option>
                    <option value="Dan Lain Lain">Dan Lain Lain</option>
                </select>
            </div>

            <div class="form-group mb-4">
                <label for="tanggal_pengumuman">Tanggal Pengumuman</label>
                <input type="date" name="tanggal_pengumuman" id="tanggal_pengumuman" class="form-control" required>
            </div>

            <div class="form-group mb-4">
                <label for="attachment">Lampiran (Attachment)</label>
                <input type="file" name="attachment" id="attachment" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
            </div>

            <div class="form-group mb-4">
                <label for="keterangan">Keterangan / Note</label>
                <textarea name="keterangan" id="keterangan" class="form-control" rows="3"></textarea>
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

