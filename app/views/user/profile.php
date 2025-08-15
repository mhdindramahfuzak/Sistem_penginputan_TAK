<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Profile | Sistem Pencatatan Prestasi</title>
  <!-- link css bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" />
  <!-- link css bootstrap -->
</head>

<body>
  <form action="">
    <div class="container">
      <div class="row justify-content-center my-5">
        <div class="col-sm-8">
          <!-- Atur ukuran kolom sesuai kebutuhan -->
          <div class="card my-lg-5">
            <h5 class="card-header" style="font-weight: 600">
              Detail Profile Mahasiswa
            </h5>
            <div class="card-body table-responsive my-1">
              <table class="table" style="font-weight: 600 !important">
                <tr class="align-middle">
                  <td class="">Nama Lengkap</td>
                  <td>:</td>
                  <td class="col-lg-8"><?= $data['data']['nama_lengkap'] ?></td>
                </tr>
                <tr class="align-middle">
                  <td>Nim</td>
                  <td>:</td>
                  <td><?= $data['data']['nim'] ?></td>
                </tr>
                <tr class="align-middle">
                  <td>Email</td>
                  <td>:</td>
                  <td><?= $data['data']['email'] ?></td>
                </tr>
                <tr class="align-middle">
                  <td>Kelas</td>
                  <td>:</td>
                  <td><?= $data['data']['kelas'] ?></td>
                </tr>
                <tr class="align-middle">
                  <td>Prodi Mahasiswa</td>
                  <td>:</td>
                  <td><?= $data['data']['prodi'] ?></td>
                </tr>
                <tr class="align-middle">
                  <td>Generasi Mahasiswa</td>
                  <td>:</td>
                  <td>Generasi <?= $data['data']['angkatan'] ?></td>
                </tr>

              </table>
              <a href="<?= BASEURL ?>/Prestasi" class="btn btn-secondary mt-4">Kembali</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</body>

</html>