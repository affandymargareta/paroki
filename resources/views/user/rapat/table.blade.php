           
          
    @extends('layouts.seller')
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
              <h3>Ruang Rapat</h3>
              <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalCreate">+ Tambah Data</button>

              <table id="example" class="table table-striped table-bordered nowrap" style="width:100%">
                  <thead class="thead-dark">
                      <tr>
                          <th>ID</th>
                          <th>Nama Lengkap</th>
                          <th>No Telepon</th>
                          <th>Jabatan</th>
                          <th>Ruang Rapat</th>
                          <th>Check In</th>
                          <th>Time Check In</th>
                          <th>Check Out</th>
                          <th>Time Check Out</th>
                          <th>Status</th>
                          <th>Aksi</th>
                      </tr>
                  </thead>
                  <tbody>
                      @foreach($rapat as $item)
                      <tr id="row-{{ $item->id }}">
                          <td>{{ $item->id }}</td>
                          <td>{{ $item->nama_lengkap }}</td>
                          <td>{{ $item->no_telepon }}</td>
                          <td>{{ $item->jabatan }}</td>
                          <td>{{ $item->ruang_rapat }}</td>
                          <td>{{ \Carbon\Carbon::parse($item->check_in)->format('d-m-Y') }}</td>
                          <td>{{ \Carbon\Carbon::parse($item->time_check_in)->format('H:i') }}</td>
                          <td>{{ \Carbon\Carbon::parse($item->check_out)->format('d-m-Y') }}</td>
                          <td>{{ \Carbon\Carbon::parse($item->time_check_out)->format('H:i') }}</td>
                           <td>
                            @if ($item->status == 1)
                                Setuju
                            @elseif ($item->status == 2)
                                Menunggu Persetujuan
                            @else
                                Tidak Disetujui
                            @endif
                          </td>
                          <td>

                              <button class="btn btn-success btn-sm btn-approval" data-id="{{ $item->id }}">Approval</button>
                              <button class="btn btn-warning btn-sm editbb" data-id="{{ $item->id }}">Edit</button>
                              <button class="btn btn-danger btn-sm deletebb" data-id="{{ $item->id }}">Hapus</button>
                          </td>
                      </tr>
                      @endforeach
                  </tbody>
              </table>

              <!-- Modal Create -->
              <div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog">
                      <form id="formCreate">
                          <div class="modal-content">
                              <div class="modal-header">
                                  <h5 class="modal-title">Tambah Rapat</h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>
                              <div class="modal-body">
                                  <div class="form-group">
                                      <label>Nama Lengkap</label>
                                      <input type="text" name="nama_lengkap" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label>No Telepon / Handphone</label>
                                      <input type="text" name="no_telepon" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label>Jabatan</label>
                                      <select name="jabatan" class="form-control" required>
                                          <option value="">DPH</option>
                                          <option value="Sekai / SubSeksi / Kategorial">Sekai / SubSeksi / Kategorial</option>
                                          <option value="Sekretariat">Sekretariat</option>
                                          <option value="Dan Lain Lain">Dan Lain Lain</option>
                                      </select>
                                  </div>
                                  <div class="form-group">
                                      <label>Ruang Rapat</label>
                                      <select name="ruang_rapat" class="form-control" required>
                                          <option value="Ruang Rapat PSE">Ruang Rapat PSE</option>
                                          <option value="Ruang Rapat Taman Doa">Ruang Rapat Taman Doa</option>
                                          <option value="Ruang Rapat Klinik Asisi">Ruang Rapat Klinik Asisi</option>
                                      </select>
                                  </div>
                                  <div class="form-group">
                                      <label>Check In</label>
                                      <input type="date" name="check_in" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label>Time Check In</label>
                                      <input type="time" name="time_check_in" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label>Check Out</label>
                                      <input type="date" name="check_out" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label>Time Check Out</label>
                                      <input type="time" name="time_check_out" class="form-control" required>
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
                                  <h5 class="modal-title">Edit Rapat</h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>
                              <div class="modal-body">
                                  <div class="form-group">
                                      <label>Nama Lengkap</label>
                                      <input type="text" name="nama_lengkap" id="edit_nama_lengkap" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label>No Telepon / Handphone</label>
                                      <input type="text" name="no_telepon" id="edit_no_telepon" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label>Jabatan</label>
                                      <select name="jabatan" id="edit_jabatan" class="form-control" required>
                                          <option value="">DPH</option>
                                          <option value="Sekai / SubSeksi / Kategorial">Sekai / SubSeksi / Kategorial</option>
                                          <option value="Sekretariat">Sekretariat</option>
                                          <option value="Dan Lain Lain">Dan Lain Lain</option>
                                      </select>
                                  </div>
                                  <div class="form-group">
                                      <label>Ruang Rapat</label>
                                      <select name="ruang_rapat" id="edit_ruang_rapat" class="form-control" required>
                                          <option value="Ruang Rapat PSE">Ruang Rapat PSE</option>
                                          <option value="Ruang Rapat Taman Doa">Ruang Rapat Taman Doa</option>
                                          <option value="Ruang Rapat Klinik Asisi">Ruang Rapat Klinik Asisi</option>
                                      </select>
                                  </div>
                                  <div class="form-group">
                                      <label>Check In</label>
                                      <input type="date" name="check_in" id="edit_check_in" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label>Time Check In</label>
                                      <input type="time" name="time_check_in" id="edit_time_check_in" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label>Check Out</label>
                                      <input type="date" name="check_out" id="edit_check_out" class="form-control" required>
                                  </div>
                                  <div class="form-group">
                                      <label>Time Check Out</label>
                                      <input type="time" name="time_check_out" id="edit_time_check_out" class="form-control" required>
                                  </div>
                              </div>
                              <div class="modal-footer">
                                  <button type="submit" class="btn btn-success">Update</button>
                              </div>
                          </div>
                      </form>
                  </div>
              </div>

              <!-- Modal Approval -->
              <div class="modal fade" id="modalApproval" tabindex="-1" role="dialog" aria-labelledby="modalApprovalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                  <form id="formApproval">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Persetujuan Status Iklan</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                          <input type="hidden" id="approval_id">
                          <div class="form-group">
                              <label>Status</label>
                              <select name="status" id="approval_status" class="form-control" required>
                                  <option value="1">Setuju</option>
                                  <option value="2">Menunggu</option>
                                  <option value="3">Dibatalkan</option>
                              </select>
                          </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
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
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- DataTables Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <!-- DataTables Buttons -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">

    <style>
      .dataTables_wrapper .dt-buttons {
        margin-bottom: 10px;
      }
    </style>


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
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <!-- DataTables Buttons -->
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.colVis.min.js"></script>

    <!-- Dependencies for export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

    <script>
      $(document).ready(function () {
        $('#example').DataTable({
          scrollX: true,
          responsive: true,
          dom: 'Bfrtip',
          buttons: [
            { extend: 'copy', text: 'Salin' },
            { extend: 'csv', text: 'CSV' },
            { extend: 'excel', text: 'Excel' },
            { extend: 'pdf', text: 'PDF' },
            { extend: 'print', text: 'Cetak' },
            { extend: 'colvis', text: 'Kolom' }
          ],
          language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data tersedia",
            zeroRecords: "Data tidak ditemukan",
            paginate: {
              first: "Pertama",
              last: "Terakhir",
              next: "Berikutnya",
              previous: "Sebelumnya"
            },
            buttons: {
              colvis: 'Tampilkan Kolom'
            }
          }
        });
      });
    </script>
      <script>
      $(document).ready(function(){
          let token = $('meta[name="csrf-token"]').attr('content');

          // CREATE
          $('#formCreate').submit(function(e){
              e.preventDefault();
              $.ajax({
                  url: "{{ url('user/rapat') }}",
                  type: "POST",
                  data: $(this).serialize(),
                  headers: {'X-CSRF-TOKEN': token},
                  success: function(res){
                      $('#modalCreate').modal('hide');
                      let item = res.data;
                      let row = `
                          <tr id="row-${item.id}">
                              <td>${item.id}</td>
                              <td>${item.nama_lengkap}</td>
                              <td>${item.no_telepon}</td>
                              <td>${item.jabatan}</td>
                              <td>${item.ruang_rapat}</td>
                              <td>${item.check_in}</td>
                              <td>${item.time_check_in}</td>
                              <td>${item.check_out}</td>
                              <td>${item.time_check_out}</td>
                              <td>${item.status}</td>
                              <td>
                                  <button class="btn btn-warning btn-sm editbb" data-id="${item.id}">Edit</button>
                                  <button class="btn btn-danger btn-sm deletebb" data-id="${item.id}">Hapus</button>
                              </td>
                          </tr>`;
                      $('#example tbody').append(row);
                      $('#formCreate')[0].reset();
                  },
                  error: function(){
                      alert("Gagal menambah data");
                  }
              });
          });

          // Saat tombol "Approval" diklik → tampilkan modal
          $(document).on('click', '.btn-approval', function() {
              let id = $(this).data('id');
              $('#approval_id').val(id);
              $('#approval_status').val('1'); // default: Setuju
              $('#modalApproval').modal('show');
          });

          // Saat form dalam modal disubmit
          $('#formApproval').on('submit', function(e) {
              e.preventDefault();

              let id = $('#approval_id').val();
              let status = $('#approval_status').val();

              $.ajax({
                  url: "{{ url('user/rapat') }}/" + id,
                  type: "POST",
                  data: {
                      _method: "PUT",
                      _token: "{{ csrf_token() }}",
                      status: status
                  },
                  success: function(response) {
                      $('#modalApproval').modal('hide');
                      alert("Status berhasil diperbarui.");
                      location.reload();
                  },
                  error: function(xhr) {
                      console.error("Gagal memperbarui status:", xhr.responseText);
                      alert("Terjadi kesalahan saat memperbarui status.");
                  }
              });
          });


          // SHOW EDIT
          $(document).on('click', '.editbb', function(){
              let id = $(this).data('id');
              $.get("{{ url('user/rapat') }}/" + id, function(item){
                  $('#edit_id').val(item.id);
                  $('#edit_nama_lengkap').val(item.nama_lengkap);
                  $('#edit_no_telepon').val(item.no_telepon);
                  $('#edit_jabatan').val(item.jabatan);
                  $('#edit_ruang_rapat').val(item.ruang_rapat);
                  $('#edit_check_in').val(item.check_in);
                  $('#edit_time_check_in').val(item.time_check_in);
                  $('#edit_check_out').val(item.check_out);
                  $('#edit_time_check_out').val(item.time_check_out);
                  $('#modalEdit').modal('show');
              });
          });

          // UPDATE
          $('#formEdit').submit(function(e){
              e.preventDefault();
              let id = $('#edit_id').val();
              $.ajax({
                  url: "{{ url('user/rapat') }}/" + id,
                  type: "POST",
                  data: $(this).serialize() + '&_method=PUT',
                  headers: {'X-CSRF-TOKEN': token},
                  success: function(res){
                      $('#modalEdit').modal('hide');
                      let item = res.data;
                      let row = `
                          <td>${item.id}</td>
                          <td>${item.nama_lengkap}</td>
                          <td>${item.no_telepon}</td>
                          <td>${item.jabatan}</td>
                          <td>${item.ruang_rapat}</td>
                          <td>${item.check_in}</td>
                          <td>${item.time_check_in}</td>
                          <td>${item.check_out}</td>
                          <td>${item.time_check_out}</td>
                          <td>${item.status}</td>
                          <td>
                              <button class="btn btn-warning btn-sm editbb" data-id="${item.id}">Edit</button>
                              <button class="btn btn-danger btn-sm deletebb" data-id="${item.id}">Hapus</button>
                          </td>`;
                      $('#row-'+id).html(row);
                  },
                  error: function(){
                      alert("Gagal update data");
                  }
              });
          });

          // DELETE
          $(document).on('click', '.deletebb', function(){
              let id = $(this).data('id');
              if (!confirm('Yakin hapus data?')) return;
              $.ajax({
                  url: "{{ url('user/rapat') }}/" + id,
                  type: 'POST',
                  data: {_method: 'DELETE', _token: token},
                  success: function(res){
                      $('#row-' + id).fadeOut(500, function(){ $(this).remove(); });
                  },
                  error: function(){
                      alert('Gagal hapus data');
                  }
              });
          });
      });
      </script>
    @endsection
