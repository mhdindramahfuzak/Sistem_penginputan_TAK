<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Sistem Prestasi</title>
    <style>
        input {
            outline: none !important;
        }
    </style>

    <link rel="shortcut icon" href="<?= BASEURL; ?>/img/favicon/favicon.png" type="image/png" />

    <!-- css & ajax -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.2/css/bootstrap.min.css">
    <!-- css & ajax -->

</head>

<body>
    <div class="text-center">
        <img class="" src="<?= BASEURL; ?>/img/pcrlogo.png" style="width: 25%;" alt="">
    </div>

    <form class="container-fluid shadow  w-50 px-3 pb-lg- py-lg-3 rounded-3" action="<?= BASEURL; ?>/login/sendEmail" method="POST">
        <h3 class="text-center mb-4 fw-bold">Buat Akun Mahasiswa</h3>
        <div class="row">
            <div class="form-group">
                <label for="" class="mx-2 my-2" style="font-weight:600;" hidden></label>
                <input class="form-control" name="id" type="hidden" placeholder="Nama Lengkap" hidden>
            </div>
            <div class="col-sm-12 col-lg-12 my-2">
                <div class="form-group">
                    <label for="" class="mx-2 my-2" style="font-weight:600;">Nama Lengkap</label>
                    <input class="form-control" name="nama" type="text" placeholder="Nama Lengkap" required>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 my-2">
                <div class="form-group">
                    <label for="" class="mx-2 my-2" style="font-weight:600;">NIM</label>
                    <input class="form-control" name="nim" type="number" placeholder="NIM" required>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 my-2">
                <div class="form-group">
                    <label for="" class="mx-2 my-2" style="font-weight:600;">Kelas</label>
                    <input class="form-control" name="kelas" type="text" placeholder="Kelas" required>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 my-2">
                <div class="form-group">
                    <label for="" class="mx-2 my-2" style="font-weight:600;">Prodi</label>
                    <div class="input-group">
                        <select class="form-select" id="inputGroupSelect02" name="prodi">
                            <option disabled selected>-</option>
                            <option value="Teknik Elektronika Telekomunikasi">Teknik Elektronika Telekomunikasi</option>
                            <option value="Teknik Listrik">Teknik Listrik</option>
                            <option value="Teknik Mesin">Teknik Mesin</option>
                            <option value="Teknologi Rekayasa Jaringan Telekomunikasi">Teknologi Rekayasa Jaringan Telekomunikasi</option>
                            <option value="Teknologi Rekayasa Sistem Elektronika">Teknologi Rekayasa Sistem Elektronika</option>
                            <option value="Teknologi Rekayasa Mekatronika">Teknologi Rekayasa Mekatronika</option>
                            <option value="Teknik Informatika">Teknik Informatika</option>
                            <option value="Sistem Informasi">Sistem Informasi</option>
                            <option value="Teknologi Rekayasa Komputer">Teknologi Rekayasa Komputer</option>
                            <option value="Akuntansi Perpajakan">Akuntansi Perpajakan</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 my-2">
                <div class="form-group">
                    <label for="" class="mx-2 my-2" style="font-weight:600;">Angkatan</label>
                    <input class="form-control" name="angkatan" type="number" placeholder="Angkatan" required>
                </div>
            </div>
            <div class="col-sm-12 col-lg-12 my-2">
                <div class="form-group">
                    <label for="" class="mx-2 shadow-none my-2" style="font-weight:600;">Email</label>
                    <input class="form-control" name="email" type="email" placeholder="Email" required>
                </div>
            </div>
            <div class="col-sm-12 col-lg-12 my-2">
                <div class="form-group">
                    <label for="" class="mx-2 my-2" style="font-weight:600;">Password</label>
                    <input class="form-control" id="password" name="password" type="password" placeholder="Password" required>
                </div>
            </div>
            <div class="col-sm-12 col-lg-12 my-2">
                <div class="form-group">
                    <label for="" class="mx-2 my-2" style="font-weight:600;">Konfirmasi Password</label>
                    <input class="form-control" id="confirmPassword" type="password" placeholder="Konfirmasi Password" required>
                </div>
            </div>
            <div class="col-sm-12 col-lg-12 my-2">
                <div class="form-group">
                    <button type="submit" class="col-12 btn btn-primary fw-bold py-2">
                        Daftar
                    </button>
                    <p class="text-center mt-3">Sudah Memiliki Akun? <a href="<?= BASEURL; ?>/login" style="text-decoration: none;color: black;" class="fw-medium">Masuk </a>ATAU masuk sebagai Admin? <a href="<?= BASEURL ?>/Login/regisDosen" class="text-decoration-none text-dark fw-semibold">Buat Akun.</a></p>
                </div>
            </div> 
        </div>
    </form>

    <!-- footer -->
    <footer id="footer" class="text-center  w-100  fixed-bottom position-relative" style="margin-top: 1%;">
        <p class="text-secondary">
            Sistem Pencatatan Prestasi |
            <a href="https://pcr.ac.id/" style="text-decoration: none" class="text-secondary" target="_blank">PCR</a>
            @ 2023
        </p>
    </footer>
    <!-- footer -->

    <!-- js sweet alert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script>
        document.querySelector("form").addEventListener("submit", function(event) {
            event.preventDefault(); // Prevent the form from submitting immediately

            // Cek kesesuaian password dan konfirmasi password
            if (!validatePassword()) {
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan!',
                    text: 'Password dan Konfirmasi Password tidak sesuai',
                });
                return;
            }

            // Menampilkan Sweet Alert jika data berhasil ditambahkan
            Swal.fire({
                icon: 'success',
                title: 'Akun Berhasil Dibuat!',
                text: 'Silahkan Verifikasi Akun Anda di Gmail!',
                onClose: function() {
                    // Setelah Sweet Alert ditutup, submit form secara manual
                    event.target.submit();
                }
            });
        });

        function validatePassword() {
            var password = document.getElementById("password").value;
            var confirmPassword = document.getElementById("confirmPassword").value;

            return password === confirmPassword;
        }
    </script>
    <!-- js sweetalert -->

    <!-- js ajax -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js" integrity="sha384-fbbOQedDUMZZ5KreZpsbe1LCZPVmfTnH7ois6mU1QK+m14rQ1l2bGBq41eYeM/fS" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.2/js/bootstrap.bundle.min.js"></script>
    <!-- js ajax -->
</body>

</html>