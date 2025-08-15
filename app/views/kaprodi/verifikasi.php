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
                                    <tr>
                                        <th>No</th>
                                        <th>Nim</th>
                                        <th>Nama</th>
                                        <th>Nama Prestasi</th>
                                        <th>Angkatan</th>
                                        <th>Detail</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    foreach ($data['data'] as $pres) :
                                    ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $pres['nim']; ?></td>
                                            <td><?= $pres['nama_lengkap']; ?></td>
                                            <td><?= $pres['kategori'] ?> - <?= $pres['nama_prestasi'] ?></td>
                                            <td>Generasi <?= $pres['angkatan']; ?></td>
                                            <td align="center">
                                                <a href="<?= BASEURL; ?>/Kaprodi/detailVerifikasi/<?= $pres['id_prestasi']; ?>" class="btn btn-info"><i class="bi bi-eye-fill"></i> Lihat</a>
                                            </td>
                                            <td>
                                                <a href="<?= BASEURL; ?>/Kaprodi/terima/<?= $pres['id_prestasi']; ?>" class="btn btn-success" id="approve"><i class="bi bi-check-lg"></i></a>
                                                <a href="<?= BASEURL; ?>/Kaprodi/tolak/<?= $pres['id_prestasi']; ?>" class="btn btn-danger" id="reject"><i class="bi bi-trash3-fill"></i></a>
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
</script>
<!-- script sweetalert -->

</html>