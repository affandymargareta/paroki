           
          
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
            <h3>Daftar Pengguna</h3>
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalCreate">+ Tambah Data</button>

            <table id="example" class="table table-striped table-bordered">
              <thead class="thead-dark">
                <tr>
                  <th>ID</th>
                  <th>Nama</th>
                  <th>Email</th>
                  <th>Jabatan</th>
                  <th>Verifikasi Email</th>
                  <th>Dibuat Pada</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($users as $item)
                <tr id="row-{{ $item->id }}">
                  <td>{{ $item->id }}</td>
                  <td>{{ $item->name ?? '-' }}</td>
                  <td>{{ $item->email ?? '-' }}</td>
                  <td>{{ $item->jabatan ?? '-' }}</td>
                  <td>
                    @if ($item->email_verified_at)
                      <span class="text-success">Terverifikasi</span>
                    @else
                      <span class="text-danger">Belum Verifikasi</span>
                    @endif
                  </td>
                  <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                  <td>
                    <button class="btn btn-warning btn-sm editbb" data-id="{{ $item->id }}">Edit</button>
                    <button class="btn btn-danger btn-sm deletebb" data-id="{{ $item->id }}">Hapus</button>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="7" class="text-center">Tidak ada data pengguna.</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <!-- Modal Create -->
          <div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
              <form id="formCreate">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Tambah Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <div class="form-group mb-2">
                      <label>Nama Lengkap</label>
                      <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group mb-2">
                      <label>Email</label>
                      <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group mb-2">
                      <label>Jabatan</label>
                      <input type="text" name="jabatan" class="form-control">
                    </div>
                    <div class="form-group mb-2">
                      <label>Password</label>
                      <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group mb-2">
                      <label>Password Confirmation</label>
                      <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password">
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
                    <h5 class="modal-title">Edit Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <div class="form-group mb-2">
                      <label>Nama Lengkap</label>
                      <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="form-group mb-2">
                      <label>Email</label>
                      <input type="email" name="email" id="edit_email" class="form-control" required>
                    </div>
                    <div class="form-group mb-2">
                      <label>Jabatan</label>
                      <input type="text" name="jabatan" id="edit_jabatan" class="form-control">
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
    </script>
    <script>
    $(document).ready(function(){
      let token = $('meta[name="csrf-token"]').attr('content');

      // CREATE
      $('#formCreate').submit(function(e){
        e.preventDefault();
        $.ajax({
          url: "{{ route('admin.pengguna.store') }}",
          type: "POST",
          data: $(this).serialize(),
          headers: {'X-CSRF-TOKEN': token},
          success: function(res){
            $('#modalCreate').modal('hide');
            let item = res.data;
            let row = `
              <tr id="row-${item.id}">
                <td>${item.id}</td>
                <td>${item.name}</td>
                <td>${item.email}</td>
                <td>${item.jabatan ?? '-'}</td>
                <td>${item.email_verified_at ? '<span class="text-success">Terverifikasi</span>' : '<span class="text-danger">Belum Verifikasi</span>'}</td>
                <td>${item.created_at}</td>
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

      // SHOW EDIT
      $(document).on('click', '.editbb', function(){
        let id = $(this).data('id');
        $.get("{{ url('admin/pengguna') }}/" + id, function(item){
          $('#edit_id').val(item.id);
          $('#edit_name').val(item.name);
          $('#edit_email').val(item.email);
          $('#edit_jabatan').val(item.jabatan);
          $('#modalEdit').modal('show');
        });
      });

      // UPDATE
      $('#formEdit').submit(function(e){
        e.preventDefault();
        let id = $('#edit_id').val();
        $.ajax({
          url: "{{ url('admin/pengguna') }}/" + id,
          type: "POST",
          data: $(this).serialize() + '&_method=PUT',
          headers: {'X-CSRF-TOKEN': token},
          success: function(res){
            $('#modalEdit').modal('hide');
            let item = res.data;
            let row = `
              <td>${item.id}</td>
              <td>${item.name}</td>
              <td>${item.email}</td>
              <td>${item.jabatan ?? '-'}</td>
              <td>${item.email_verified_at ? '<span class="text-success">Terverifikasi</span>' : '<span class="text-danger">Belum Verifikasi</span>'}</td>
              <td>${item.created_at}</td>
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
          url: "{{ url('admin/pengguna') }}/" + id,
          type: 'POST',
          data: {_method: 'DELETE', _token: token},
          success: function(res){
            $('#row-' + id).fadeOut(500, function(){
              $(this).remove();
            });
          },
          error: function(){
            alert('Gagal hapus data');
          }
        });
      });

    });
    </script>
    @endsection
