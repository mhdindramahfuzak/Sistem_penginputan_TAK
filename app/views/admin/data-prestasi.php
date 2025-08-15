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
                    <h3>Data Prestasi Mahasiswa</h3>
               </div>

               <section class="section">
                    <div class="card">
                         <div class="card-body">
                              <div class="mb-4" align="right">
                                   <a href="<?=BASEURL;?>/Admin/CetakPDF" class="btn btn-danger" style="margin-right: 10px;"><i class="bi bi-file-earmark-pdf-fill"></i> PDF</a>
                                   <a href="<?=BASEURL;?>/Admin/Excel" class="btn btn-success"><i class="bi bi-file-earmark-spreadsheet-fill"> Excel</i></a>
                              </div>

                              <div class="table-responsive">
                                   <table class="table table-bordered nowrap" id="table1">
                                        <thead>
                                             <tr align="center">
                                                  <th>No</th>
                                                  <th>Nim</th>
                                                  <th>Nama</th>
                                                  <th>Nama Prestasi</th>
                                                  <th>Program Studi</th>
                                                  <th>Aksi</th>
                                             </tr>
                                        </thead>
                                        <tbody>
                                             <?php
                                             $no = 1;
                                             $id = 1;
                                             foreach ($data['data'] as $pres) :
                                             ?>
                                                  <tr>
                                                       <td><?= $no++; ?></td>
                                                       <td><?= $pres['nim']; ?></td>
                                                       <td><?= $pres['nama_lengkap']; ?></td>
                                                       <td><?= $pres['kategori'] ?> - <?= $pres['nama_prestasi'] ?></td>
                                                       <td><?= $pres['prodi']; ?></td>
                                                       <td align="center">
                                                            <a href="<?= BASEURL; ?>/admin/detail/<?= $pres['id_prestasi']; ?>" class="btn btn-info"><i class="bi bi-eye-fill"></i> Lihat</a>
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
                    <div class="footer clearfix mb-0 text-muted text-center">
                         <p>Sistem Pencatatan Prestasi &copy; PCR | 2023</p>
                    </div>
               </footer>
          </div>
     </div>
</body>

</html>