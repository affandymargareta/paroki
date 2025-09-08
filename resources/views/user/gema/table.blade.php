           
          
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
          
        <!-- Blade View -->
            <div class="container mt-4">
              <h3>Data Gema</h3>
              <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate">+ Tambah Data</button>
              <table id="example" class="table table-striped table-bordered nowrap" style="width:100%">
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
                          <th>Status</th>
                          <th>Aksi</th>
                      </tr>
                  </thead>
                  <tbody>
                      @foreach($gema as $item)
                      <tr id="row-{{ $item->id }}">
                          <td>{{ $item->id }}</td>
                          <td>{{ $item->nama_lengkap }}</td>
                          <td>{{ $item->no_telepon }}</td>
                          <td>{{ $item->iklan }}</td>
                          <td>{{ $item->keterangan }}</td>
                          <td>{{ $item->tanggal_mulai ? \Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y') : '-' }}</td>
                          <td>{{ $item->tanggal_akhir ? \Carbon\Carbon::parse($item->tanggal_akhir)->format('d-m-Y') : '-' }}</td>
                          <td>Rp. {{ number_format($item->jumlah_transfer, 2, ',', '.') }}</td>
                          <td>
                              @if ($item->sample_gambar)
                                  <a href="{{ asset('images/'.$item->sample_gambar) }}" target="_blank">Lihat Gambar</a>
                              @else
                                  Tidak Ada
                              @endif
                          </td>
                          <td>
                              @if ($item->bukti_transfer)
                                  <a href="{{ asset('images/'.$item->bukti_transfer) }}" target="_blank">Lihat Bukti</a>
                              @else
                                  Tidak Ada
                              @endif
                          </td>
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
                    <form id="formCreate" enctype="multipart/form-data">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Tambah Gema</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <!-- Form langsung tanpa include -->
                                <div class="form-group mb-2">
                                    <label>Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" class="form-control" required>
                                </div>
                                <div class="form-group mb-2">
                                    <label>No Telpon / Handphone</label>
                                    <input type="text" name="no_telepon" class="form-control" required>
                                </div>
                                <div class="form-group mb-2">
                                    <label>Iklan</label>
                                    <select name="iklan" class="form-control" required>
                                        <option value="3 Baris 3 Baris Kalimat Rp. 50.000">3 Baris 3 Baris Kalimat Rp. 50.000</option>
                                        <option value="1/4 Halaman Rp. 100.000">1/4 Halaman Rp. 100.000</option>
                                        <option value="1/2 Halaman Rp. 200.000">1/2 Halaman Rp. 200.000</option>
                                        <option value="1 Halaman Rp. 400.000">1 Halaman Rp. 400.000</option>
                                    </select>
                                </div>
                                <div class="form-group mb-2">
                                    <label>Sample Gambar</label>
                                    <input type="file" name="sample_gambar" class="form-control">
                                </div>
                                <div class="form-group mb-2">
                                    <label>Keterangan</label>
                                    <textarea name="keterangan" class="form-control"></textarea>
                                </div>
                                <div class="form-group mb-2">
                                    <label>Tanggal Mulai</label>
                                    <input type="date" name="tanggal_mulai" class="form-control" required>
                                </div>
                                <div class="form-group mb-2">
                                    <label>Tanggal Akhir</label>
                                    <input type="date" name="tanggal_akhir" class="form-control" required>
                                </div>
                                <div class="form-group mb-2">
                                    <label>Jumlah Transfer</label>
                                    <input type="number" name="jumlah_transfer" class="form-control" required>
                                </div>
                                <div class="form-group mb-2">
                                    <label>Bukti Transfer</label>
                                    <input type="file" name="bukti_transfer" class="form-control" required>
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
                    <form id="formEdit" enctype="multipart/form-data">
                        <input type="hidden" name="id" id="edit_id">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Gema</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <!-- Form langsung tanpa include -->
                                <div class="form-group mb-2">
                                    <label>Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" id="edit_nama_lengkap" class="form-control" required>
                                </div>
                                <div class="form-group mb-2">
                                    <label>No Telpon / Handphone</label>
                                    <input type="text" name="no_telepon" id="edit_no_telepon" class="form-control" required>
                                </div>
                                <div class="form-group mb-2">
                                    <label>Iklan</label>
                                    <select name="iklan" id="edit_iklan" class="form-control" required>
                                        <option value="3 Baris 3 Baris Kalimat Rp. 50.000">3 Baris 3 Baris Kalimat Rp. 50.000</option>
                                        <option value="1/4 Halaman Rp. 100.000">1/4 Halaman Rp. 100.000</option>
                                        <option value="1/2 Halaman Rp. 200.000">1/2 Halaman Rp. 200.000</option>
                                        <option value="1 Halaman Rp. 400.000">1 Halaman Rp. 400.000</option>
                                    </select>
                                </div>
                                <div class="form-group mb-2">
                                    <label>Sample Gambar</label>
                                    <input type="file" name="sample_gambar" id="edit_sample_gambar" class="form-control">
                                </div>
                                <div class="form-group mb-2">
                                    <label>Keterangan</label>
                                    <textarea name="keterangan" id="edit_keterangan" class="form-control"></textarea>
                                </div>
                                <div class="form-group mb-2">
                                    <label>Tanggal Mulai</label>
                                    <input type="date" name="tanggal_mulai" id="edit_tanggal_mulai" class="form-control" required>
                                </div>
                                <div class="form-group mb-2">
                                    <label>Tanggal Akhir</label>
                                    <input type="date" name="tanggal_akhir" id="edit_tanggal_akhir" class="form-control" required>
                                </div>
                                <div class="form-group mb-2">
                                    <label>Jumlah Transfer</label>
                                    <input type="number" name="jumlah_transfer" id="edit_jumlah_transfer" class="form-control" required>
                                </div>
                                <div class="form-group mb-2">
                                    <label>Bukti Transfer</label>
                                    <input type="file" name="bukti_transfer" id="edit_bukti_transfer" class="form-control">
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
            let formData = new FormData(this);
            $.ajax({
                url: "{{ url('user/egema') }}",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                headers: {'X-CSRF-TOKEN': token},
                success: function(res){
                    $('#modalCreate').modal('hide');
                    let item = res.data;
                    let row = `
                        <tr id="row-${item.id}">
                            <td>${item.id}</td>
                            <td>${item.nama_lengkap}</td>
                            <td>${item.no_telepon}</td>
                            <td>${item.iklan}</td>
                            <td>${item.keterangan ?? ''}</td>
                            <td>${item.tanggal_mulai ?? '-'}</td>
                            <td>${item.tanggal_akhir ?? '-'}</td>
                            <td>Rp. ${parseFloat(item.jumlah_transfer).toLocaleString()}</td>
                            <td>${item.sample_gambar ? '<a href="/images/' + item.sample_gambar + '" target="_blank">Lihat</a>' : 'Tidak Ada'}</td>
                            <td>${item.bukti_transfer ? '<a href="/images/' + item.bukti_transfer + '" target="_blank">Lihat</a>' : 'Tidak Ada'}</td>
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
                url: "{{ url('user/egema') }}/" + id,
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
            $.get("{{ url('user/egema') }}/" + id, function(item){
                $('#edit_id').val(item.id);
                $('#edit_nama_lengkap').val(item.nama_lengkap);
                $('#edit_no_telepon').val(item.no_telepon);
                $('#edit_iklan').val(item.iklan);
                $('#edit_keterangan').val(item.keterangan);
                $('#edit_tanggal_mulai').val(item.tanggal_mulai);
                $('#edit_tanggal_akhir').val(item.tanggal_akhir);
                $('#edit_jumlah_transfer').val(item.jumlah_transfer);
                $('#modalEdit').modal('show');
            });
        });

        // UPDATE
        $('#formEdit').submit(function(e){
            e.preventDefault();
            let id = $('#edit_id').val();
            let formData = new FormData(this);
            formData.append('_method', 'PUT');

            $.ajax({
                url: "{{ url('user/egema') }}/" + id,
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                headers: {'X-CSRF-TOKEN': token},
                success: function(res){
                    $('#modalEdit').modal('hide');
                    let item = res.data;
                    let row = `
                        <td>${item.id}</td>
                        <td>${item.nama_lengkap}</td>
                        <td>${item.no_telepon}</td>
                        <td>${item.iklan}</td>
                        <td>${item.keterangan ?? ''}</td>
                        <td>${item.tanggal_mulai ?? '-'}</td>
                        <td>${item.tanggal_akhir ?? '-'}</td>
                        <td>Rp. ${parseFloat(item.jumlah_transfer).toLocaleString()}</td>
                        <td>${item.sample_gambar ? '<a href="/images/' + item.sample_gambar + '" target="_blank">Lihat</a>' : 'Tidak Ada'}</td>
                        <td>${item.bukti_transfer ? '<a href="/images/' + item.bukti_transfer + '" target="_blank">Lihat</a>' : 'Tidak Ada'}</td>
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
                url: "{{ url('user/egema') }}/" + id,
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
