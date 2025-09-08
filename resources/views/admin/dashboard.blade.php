           
          
    @extends('layouts.admin')
    @section('content')

      <!-- Content wrapper -->
      <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="row">
            <!-- <div class="col-xxl-8 mb-6 order-0">
              <div class="card">
                <div class="d-flex align-items-start row">
                  <div class="col-sm-7">
                    <div class="card-body">
                      <h5 class="card-title text-primary mb-3">Congratulations John! 🎉</h5>
                      <p class="mb-6">
                        You have done 72% more sales today.<br />Check your new badge in your profile.
                      </p>

                      <a href="javascript:;" class="btn btn-sm btn-outline-primary">View Badges</a>
                    </div>
                  </div>
                  <div class="col-sm-5 text-center text-sm-left">
                    <div class="card-body pb-0 px-0 px-md-6">
                      <img
                        src="../assets/img/illustrations/man-with-laptop.png"
                        height="175"
                        alt="View Badge User" />
                    </div>
                  </div>
                </div>
              </div>
            </div> -->
            <div class="col-xxl-4 col-lg-12 col-md-4 order-1">
              <div class="row">
                <div class="col-lg-6 col-md-12 col-6 mb-6">
                  <div class="card h-100">
                    <div class="card-body">
                      <!-- <div class="card-title d-flex align-items-start justify-content-between mb-4">
                        <div class="avatar flex-shrink-0">
                          <img
                            src="../assets/img/icons/unicons/chart-success.png"
                            alt="chart success"
                            class="rounded" />
                        </div>
                        <div class="dropdown">
                          <button
                            class="btn p-0"
                            type="button"
                            id="cardOpt3"
                            data-bs-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false">
                            <i class="icon-base bx bx-dots-vertical-rounded text-body-secondary"></i>
                          </button>
                          <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                            <a class="dropdown-item" href="javascript:void(0);">View More</a>
                            <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                          </div>
                        </div>
                      </div> -->
                      <p class="mb-1">Pendapatan</p>
                      <h4 class="card-title mb-3">Rp. 100000</h4>
                      <!-- <small class="text-success fw-medium"
                        ><i class="icon-base bx bx-up-arrow-alt"></i> +72.80%</small
                      > -->
                    </div>
                  </div>
                </div>
                <div class="col-lg-6 col-md-12 col-6 mb-6">
                  <div class="card h-100">
                    <div class="card-body">
                      <!-- <div class="card-title d-flex align-items-start justify-content-between mb-4">
                        <div class="avatar flex-shrink-0">
                          <img
                            src="../assets/img/icons/unicons/wallet-info.png"
                            alt="wallet info"
                            class="rounded" />
                        </div>
                        <div class="dropdown">
                          <button
                            class="btn p-0"
                            type="button"
                            id="cardOpt6"
                            data-bs-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false">
                            <i class="icon-base bx bx-dots-vertical-rounded text-body-secondary"></i>
                          </button>
                          <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt6">
                            <a class="dropdown-item" href="javascript:void(0);">View More</a>
                            <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                          </div>
                        </div>
                      </div> -->
                      <p class="mb-1">Transaksi</p>
                      <h4 class="card-title mb-3">50</h4>
                      <!-- <small class="text-success fw-medium"
                        ><i class="icon-base bx bx-up-arrow-alt"></i> +28.42%</small
                      > -->
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Total Revenue -->


            <!--/ Total Revenue -->

          </div>

          
            <div class="container mt-4">
              <h3>Gema</h3>
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalCreate">+ Tambah Data</button>

                <table id="example" class="table table-striped table-bordered">
                      <thead class="thead-dark">
                      <tr>
                        <th>ID</th>
                        <th>Nama Lengkap</th>
                        <th>No Telpon</th>
                        <th>Iklan</th>
                        <th>Keterangan</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Akhir</th>
                        <th>Jumlah Transfer</th>
                        <th>Sample Gambar</th>
                        <th>Bukti Transfer</th>
                        <th>Aksi</th>
                      </tr>
                  </thead>
                  <tbody>
                      <tr id="row-">
                          <td>id</td>
                          <td>>nama_lengkap</td>
                          <td>no_telepon</td>
                          <td>iklan</td>
                          <td>keterangan</td>
                          <td>tanggal_mulai</td>
                          <td>tanggal_akhir</td>
                          <td>Rp. jumlah_transfer</td>
                          <td>
                          </td>
                          <td>
                          </td>
                          <td>
                                <button class="btn btn-warning btn-sm editbb" data-id="">Edit</button>
                                <button class="btn btn-danger btn-sm deletebb" data-id="">Hapus</button>
                          </td>
                      </tr>
                  </tbody>
                </table>

                <!-- Modal Create -->
                <div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="formCreate">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Tambah Departemen</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                  <div class="form-group">
                                      <label for="nama_lengkap">Nama Lengkap</label>
                                      <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label for="no_telepon">No Telpon / No Handphone</label>
                                      <input type="text" name="no_telepon" id="no_telepon" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label for="iklan">Iklan</label>
                                      <select name="iklan" id="iklan" class="form-control" required>
                                          <option value="3 Baris 3 Bari Kalimat Rp. 50.000">3 Baris 3 Bari Kalimat Rp. 50.000</option>
                                          <option value="1/4 Halaman (A6) 105X148MM (Portait / Vertikal) Rp. 100.000">1/4 Halaman (A6) 105X148MM (Portait / Vertikal) Rp. 100.000</option>
                                          <option value="1/2 Halaman (A5) 148X210MM (Landscape / Horizontal) Rp. 200.000">1/2 Halaman (A5) 148X210MM (Landscape / Horizontal) Rp. 200.000</option>
                                          <option value="1 Halaman (A4) 210X297MM (Portait / Vertikal) Rp. 100.000">1 Halaman (A4) 210X297MM (Portait / Vertikal) Rp. 100.000</option>
                                      </select>
                                  </div>
                                  <div class="form-group">
                                      <label for="sample_gambar">Sample Gambar</label>
                                      <input type="file" name="sample_gambar" id="sample_gambar" class="form-control">
                                  </div>
                                  <div class="form-group">
                                      <label for="keterangan">Keterangan</label>
                                      <textarea name="keterangan" id="keterangan" class="form-control" required></textarea>
                                  </div>
                                  <div class="form-group">
                                      <label for="tanggal_mulai">Tanggal Mulai</label>
                                      <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label for="tanggal_akhir">Tanggal Akhir</label>
                                      <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label for="jumlah_transfer">Jumlah Transfer</label>
                                      <input type="text" name="jumlah_transfer" id="jumlah_transfer" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label for="bukti_transfer">Bukti Transfer</label>
                                      <input type="file" name="bukti_transfer" id="bukti_transfer" class="form-control" required>
                                  </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Modal Edit -->
                <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="formEdit">
                            <input type="hidden" name="id" id="edit_id">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Departemen</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                  <div class="form-group">
                                      <label for="nama_lengkap">Nama Lengkap</label>
                                      <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label for="no_telepon">No Telpon / No Handphone</label>
                                      <input type="text" name="no_telepon" id="no_telepon" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label for="iklan">Iklan</label>
                                      <select name="iklan" id="iklan" class="form-control" required>
                                          <option value="3 Baris 3 Bari Kalimat Rp. 50.000">3 Baris 3 Bari Kalimat Rp. 50.000</option>
                                          <option value="1/4 Halaman (A6) 105X148MM (Portait / Vertikal) Rp. 100.000">1/4 Halaman (A6) 105X148MM (Portait / Vertikal) Rp. 100.000</option>
                                          <option value="1/2 Halaman (A5) 148X210MM (Landscape / Horizontal) Rp. 200.000">1/2 Halaman (A5) 148X210MM (Landscape / Horizontal) Rp. 200.000</option>
                                          <option value="1 Halaman (A4) 210X297MM (Portait / Vertikal) Rp. 100.000">1 Halaman (A4) 210X297MM (Portait / Vertikal) Rp. 100.000</option>
                                      </select>
                                  </div>
                                  <div class="form-group">
                                      <label for="sample_gambar">Sample Gambar</label>
                                      <input type="file" name="sample_gambar" id="sample_gambar" class="form-control">
                                  </div>
                                  <div class="form-group">
                                      <label for="keterangan">Keterangan</label>
                                      <textarea name="keterangan" id="keterangan" class="form-control" required></textarea>
                                  </div>
                                  <div class="form-group">
                                      <label for="tanggal_mulai">Tanggal Mulai</label>
                                      <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label for="tanggal_akhir">Tanggal Akhir</label>
                                      <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label for="jumlah_transfer">Jumlah Transfer</label>
                                      <input type="text" name="jumlah_transfer" id="jumlah_transfer" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label for="bukti_transfer">Bukti Transfer</label>
                                      <input type="file" name="bukti_transfer" id="bukti_transfer" class="form-control" required>
                                  </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-success">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        
        </div>
        <!-- / Content -->
    
    @endsection
    @section('css')
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap4.min.css">
    <style>
      .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
        background-color: #007bff;
        color: white;
        border-radius: .25rem;
      }
      .nav-tabs .nav-link {
        border: 1px solid #dee2e6;
        border-radius: .25rem;
        margin-right: 10px;
        padding: 8px 20px;
        color: #007bff;
        display: flex;
        align-items: center;
      }
      .nav-tabs .nav-link i {
        margin-right: 5px;
      }
    </style>
    @endsection
    @section('js')
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery, Bootstrap JS, DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
    <script>
      $(document).ready(function() {
        $('#example').DataTable();
      });
    @endsection
