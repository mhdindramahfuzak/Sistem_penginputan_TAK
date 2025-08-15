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
                    <h3>Dashboard</h3>
               </div>
               <h6>Prestasi Mahasiswa</h6>
               <div class="page-content">
                    <section class="row">
                         <div class="col-12 col-lg-9">
                              <div class="row">
                                   <div class="col-6 col-lg-3 col-md-6">
                                        <div class="card">
                                             <div class="card-body px-4 py-4-5">
                                                  <div class="row">
                                                       <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                                            <div class="stats-icon purple mb-2">
                                                                 <i class="iconly-boldShow"></i>
                                                            </div>
                                                       </div>
                                                       <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-12">
                                                            <h6 class="text-muted font-semibold">Prestasi Mahasiswa</h6>
                                                            <h6 class="font-extrabold mb-0"><?= implode($data['prestasi']) ?></h6>
                                                       </div>
                                                  </div>
                                             </div>
                                        </div>
                                   </div>
                                   <div class="col-6 col-lg-3 col-md-6">
                                        <div class="card">
                                             <div class="card-body px-4 py-4-5">
                                                  <div class="row">
                                                       <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-6 d-flex justify-content-start">
                                                            <div class="stats-icon blue mb-2">
                                                                 <i class="iconly-boldProfile"></i>
                                                            </div>
                                                       </div>
                                                       <div class="col-md-8 col-lg-12 col-xl-6 col-xxl-12">
                                                            <h6 class="text-muted font-semibold">Prestasi International</h6>
                                                            <h6 class="font-extrabold mb-0"><?= implode($data['international']) ?></h6>
                                                       </div>
                                                  </div>
                                             </div>
                                        </div>
                                   </div>
                                   <div class="col-6 col-lg-3 col-md-6">
                                        <div class="card">
                                             <div class="card-body px-4 py-4-5">
                                                  <div class="row">
                                                       <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                                            <div class="stats-icon green mb-2">
                                                                 <i class="iconly-boldAdd-User"></i>
                                                            </div>
                                                       </div>
                                                       <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-12">
                                                            <h6 class="text-muted font-semibold">Prestasi Akademik</h6>
                                                            <h6 class="font-extrabold mb-0"><?= implode($data['akademik']) ?></h6>
                                                       </div>
                                                  </div>
                                             </div>
                                        </div>
                                   </div>
                                   <div class="col-6 col-lg-3 col-md-6">
                                        <div class="card">
                                             <div class="card-body px-4 py-4-5">
                                                  <div class="row">
                                                       <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                                            <div class="stats-icon red mb-2">
                                                                 <i class="iconly-boldBookmark"></i>
                                                            </div>
                                                       </div>
                                                       <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-12">
                                                            <h6 class="text-muted font-semibold">Prestasi Non-Akademik</h6>
                                                            <h6 class="font-extrabold mb-0"><?= implode($data['non-akademik']) ?></h6>
                                                       </div>
                                                  </div>
                                             </div>
                                        </div>
                                   </div>
                              </div>
                              <div class="row">
                                   <div class="col-12">
                                        <div class="card">
                                             <div class="card-header">
                                                  <h4>Prestasi Per-Tahun</h4>
                                             </div>
                                             <div class="card-body">
                                                  <div id="chartdiv"></div>
                                             </div>
                                        </div>
                                   </div>
                              </div>
                         </div>
                         <div class="col-12 col-lg-3">
                              <div class="card">
                                   <div class="card-body py-4 px-4">
                                        <div class="d-flex align-items-center">
                                             <div class="avatar avatar-lg">
                                                  <img src="<?= BASEURL; ?>/img/user.jpg" alt="Face 1" />
                                             </div>
                                             <div class="dropdown">
                                                  <button class="btn btn-white mx-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                       <?= $data['nama']['nama_lengkap'] ?>
                                                  </button>
                                                  <ul class="dropdown-menu">
                                                       <li><a class="dropdown-item" href="<?= BASEURL ?>/Admin/profile">Profile</a></li>
                                                       <li><a class="dropdown-item" href="<?= BASEURL ?>/Admin/logout">Logout</a></li>
                                                  </ul>
                                             </div>
                                        </div>
                                   </div>
                              </div>
                              <div class="card">
                                   <div class="card-header">
                                        <h4>Kategori Prestasi</h4>
                                   </div>
                                   <div class="card-body">
                                        <div id="piechartdiv"></div>
                                   </div>
                              </div>
                         </div>
                    </section>
               </div>

               <footer>
                    <div class="footer clearfix mb-0 text-muted text-center">
                         <p>Sistem Pencatatan Prestasi &copy; PCR | 2023</p>
                    </div>
               </footer>
          </div>
     </div>

</body>

</html>