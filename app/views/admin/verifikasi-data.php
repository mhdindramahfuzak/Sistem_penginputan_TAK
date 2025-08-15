<!DOCTYPE html>
<html lang="en">

<body>
     <div id="app">
          <div id="main">
               <header class="mb-3">
                    <a href="#" class="burger-btn d-block d-xl-none">
                         <i class="bi bi-justify fs-3"></i>
                    </a>
               </header>

               <div class="page-heading">
                    <h3>Verifikasi Data Mahasiswa</h3>
               </div>

               <section class="section">
                    <div class="card">
                         <div class="card-body">
                              <div class="table-responsive">
                                   <table class="table table-bordered nowrap" id="table1">
                                        <thead>
                                             <tr class="fw-semibold">
                                                  <th class="text-center">No</th>
                                                  <th class="text-center">Nim</th>
                                                  <th class="text-center">Nama</th>
                                                  <th class="text-center">Nama Prestasi</th>
                                                  <th class="text-center">Program Studi</th>
                                                  <th class="text-center">Detail</th>
                                                  <th class="text-center">Status Kaprodi</th>
                                                  <th class="text-center">Aksi</th>
                                             </tr>
                                        </thead>
                                        <tbody>
                                             <?php
                                             $no = 1;
                                             foreach ($data['data'] as $pres) :
                                             ?>
                                                  <tr>
                                                       <td class="fw-bold"><?= $no++; ?></td>
                                                       <td class="fw-bold"><?= $pres['nim']; ?></td>
                                                       <td class="fw-bold"><?= $pres['nama_lengkap']; ?></td>
                                                       <td class="fw-bold"><?= $pres['kategori'] ?> - <?= $pres['nama_prestasi'] ?></td>
                                                       <td class="fw-bold"><?= $pres['prodi']; ?></td>
                                                       <td align="center">
                                                            <a href="<?= BASEURL; ?>/Admin/detailVerifikasi/<?= $pres['id_prestasi']; ?>" class="btn btn-info"><i class="bi bi-eye-fill"></i> Lihat</a>
                                                       </td>
                                                       <td class="text-center">
                                                            <?php
                                                            if ($pres['verifyK'] == 0) {
                                                            ?>
                                                                 <button class="btn btn-warning"><i class="bi bi-clock-history"></i></button>

                                                            <?php
                                                            } else if ($pres['verifyK'] == 1) {
                                                            ?>
                                                                 <button class="btn btn-success"><i class="bi bi-file-earmark-check-fill"></i></button>
                                                            <?php
                                                            } else {
                                                            ?>
                                                                 <button class="btn btn-danger"><i class="bi bi-file-earmark-excel-fill"></i></button>
                                                            <?php
                                                            }
                                                            ?>
                                                       </td>
                                                       <td class="text-center">
                                                            <a href="<?= BASEURL; ?>/Admin/terima/<?= $pres['id_prestasi']; ?>" class="btn btn-success" id="approve"><i class="bi bi-check-lg"></i></a>
                                                            <a href="<?= BASEURL; ?>/Admin/tolak/<?= $pres['id_prestasi']; ?>" class="btn btn-danger" id="reject"><i class="bi bi-trash3-fill"></i></a>
                                                       </td>
                                                  </tr>
                                             <?php
                                             endforeach;
                                             ?>
                                        </tbody>
                                   </table>
                              </div>
                         </div>
                    </div>
               </section>

               <footer>
                    <div class="footer clearfix mb-0 text-muted text-center fixed-bottom">
                         <p>Sistem Pencatatan Prestasi &copy; PCR | 2023</p>
                    </div>
               </footer>
          </div>
     </div>
</body>

<!-- script sweetalert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="sweetalert2.all.min.js"></script>

<script>
     document.getElementById("approve").addEventListener("click", function(event) {
          event.preventDefault(); // Prevent the default behavior of the link

          // Menampilkan Sweet Alert jika data berhasil disetujui
          Swal.fire({
               title: 'Yakin Menyetujui?',
               text: "Anda tidak akan dapat mengembalikan ini!",
               icon: 'warning',
               showCancelButton: true,
               confirmButtonColor: '#5cb85c',
               cancelButtonColor: '#7c8184',
               confirmButtonText: 'Ya, Setujui'
          }).then((result) => {
               if (result.isConfirmed) {
                    Swal.fire(
                         'Berhasil',
                         'Prestasi Berhasil Di Setujui',
                         'success'
                    ).then(() => {
                         // Jika pengguna menekan tombol "OK" pada SweetAlert, lanjutkan ke tautan "approve"
                         window.location.href = document.getElementById("approve").getAttribute("href");
                    });
               }
          });
     });

     document.getElementById("reject").addEventListener("click", function(event) {
          event.preventDefault(); // Prevent the default behavior of the link

          // Menampilkan Sweet Alert jika data berhasil ditolak
          Swal.fire({
               title: 'Yakin Menolak?',
               text: "Anda tidak akan dapat mengembalikan ini!",
               icon: 'warning',
               showCancelButton: true,
               confirmButtonColor: '#d9534f',
               cancelButtonColor: '#7c8184',
               confirmButtonText: 'Ya, Menolak'
          }).then((result) => {
               if (result.isConfirmed) {
                    Swal.fire(
                         'Berhasil',
                         'Prestasi Berhasil Ditolak',
                         'success'
                    ).then(() => {
                         // Jika pengguna menekan tombol "OK" pada SweetAlert, lanjutkan ke tautan "reject"
                         window.location.href = document.getElementById("reject").getAttribute("href");
                    });
               }
          });
     });

     // Hapus instansi DataTable sebelumnya (misalnya pada bagian yang relevan di controller)
     $('#table1').DataTable().destroy();

</script>
<!-- script sweetalert -->

</html>