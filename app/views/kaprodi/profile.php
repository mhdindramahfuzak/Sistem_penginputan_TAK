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
                <h3>Detail Prestasi Mahasiswa</h3>
            </div>

            <section class="section">
                <div class="card">
                    <div class="card-body table-responsive">
                        <table class="table table-striped nowrap" id="table1">
                            <tbody>
                                <tr>
                                    <td><strong>NAMA</strong></td>
                                    <td><strong>:</strong></td>
                                    <td><strong><?= $data['data']['nama_lengkap'] ?></strong></td>
                                </tr>
                                <tr>
                                    <td><strong>NIP</strong></td>
                                    <td><strong>:</strong></td>
                                    <td><strong><?= $data['data']['nip'] ?></strong></td>
                                </tr>
                                <tr>
                                    <td><strong>Email</strong></td>
                                    <td><strong>:</strong></td>
                                    <td><strong><?= $data['data']['email'] ?></strong></td>
                                </tr>
                            </tbody>
                        </table>
                        <a href="<?= BASEURL; ?>/Kaprodi" class="btn btn-secondary">Kembali</a>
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