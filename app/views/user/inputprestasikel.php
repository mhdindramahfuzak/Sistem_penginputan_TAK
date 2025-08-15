<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Prestasi</title>

  <link rel="stylesheet" href="views/parts/header.php">
</head>

<body>
  <form action="<?= BASEURL; ?>/Prestasi/insertDataK" method="POST" enctype="multipart/form-data">
    <div class="container d-flex justify-content-center align-items-center" style="height: 88vh;">
      <div class="card p-4">
        <div class="card-title text-center">
          <img src="<?= BASEURL ?>/img/pcrlogo.png" alt="" class="img-fluid" />
        </div>
        <div class="row justify-content-center">
          <div class="col-lg-11">
            <?php

            use Google\Service\Batch\Script;

            Flasher::flash(); ?>
          </div>
          <div class="col-lg-12 mb-3" id="inputcontainer">
            <?php
            $i = 1;
            foreach ($data['nimArray'] as $nim) :
            ?>
              <input type="hidden" class="form-control" name="nim<?php echo $i; ?>" placeholder="NIM Mahasiswa" value="<?php echo $nim; ?>" />
            <?php
              $i++;
              

              $server = "localhost";
              $username = "root";
              $password = "";
              $db = "sistemprestasi";

              $koneksi = mysqli_connect($server, $username, $password, $db);

              $cek = mysqli_query($koneksi, "SELECT id_mahasiswa FROM mahasiswa WHERE nim =".$nim);
              $result = mysqli_fetch_assoc($cek);

              if ($result) {
                $id_mahasiswa = $result['id_mahasiswa'];
              }
            endforeach;
            ?>


          </div>
          <!-- input id -->
          <div class="col-lg-11">
            <input class="" type="hidden" name="id_prestasi">
          </div>
          <div class="col-lg-11">
            <input class="" type="hidden" name="id_mahasiswa"   `lue="<?= $id_mahasiswa ?>">
          </div>
          <div class="col-lg-11 mb-3">
            <input type="text" class="form-control" name="nama_prestasi" placeholder="Nama Prestasi" />
          </div>
          <div class="col-lg-11  mb-3">
            <input type="text" name="tanggal" class="form-control" placeholder="Tanggal Prestasi" onfocus="(this.type='date')" onblur="(this.type='text')">
          </div>
          <div class="col-lg-11 mb-3">
            <div class="input-group">
              <select class="form-select" id="inputGroupSelect03" name="tingkat">
                <option disabled selected>Tingkat Prestasi</option>
                <option value="Internasional">International</option>
                <option value="Nasional">Nasional</option>
                <option value="Lokal">Lokal</option>
              </select>
            </div>
          </div>
          <div class="col-lg-11 mb-3">
            <div class="input-group">
              <select class="form-select" id="inputGroupSelect02" name="juara">
                <option disabled selected>Pencapaian Juara</option>
                <option value="Juara 1">Juara 1</option>
                <option value="Juara 2">Juara 2</option>
                <option value="Juara 3">Juara 3</option>
              </select>
            </div>
          </div>
          <div class="col-lg-11 mb-3">
            <div class="input-group">
              <select class="form-select" id="inputGroupSelect02" name="kategori">
                <option disabled selected>Kategori Prestasi</option>
                <option value="Akademik">Akademik</option>
                <option value="Non-Akademik">Non-Akademik</option>
              </select>
            </div>
          </div>
          <div class="col-lg-11 mb-3">
            <input class="form-control" type="text" name="penyelenggara" placeholder="Penyelenggara">
          </div>

          <div class="col-lg-11  mb-3">
            <input class="form-control" type="text" name="tempat" placeholder="Tempat">
          </div>

          <!-- Upload File -->
          <div class="col-lg-11 mb-3">
            <div class="">
              <label for="" class="" style="font-weight:500;">Upload Setifikat</label>
              <input class="form-control" type="file" id="formFile" name="sertifikat">
            </div>
          </div>

          <!-- Upload File -->
          <div class="col-lg-11 mb-3">
            <div class="">
              <label for="" class="" style="font-weight:500;">Upload Piagam</label>
              <input class="form-control" type="file" id="formFile" name="dokumentasi">
            </div>
          </div>
        </div>
        <div class="d-flex justify-content-end mt-3">
          <button id="kirim" type="submit" class="btn btn-primary  rounded px-5 py-2 " style="font-weight: 500; letter-spacing: 1px;">KIRIM</button>
        </div>
      </div>
    </div>
  </form>
</body>

</html>