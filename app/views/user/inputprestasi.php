<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Prestasi</title>

  <link rel="stylesheet" href="views/parts/header.php">
</head>

<body>
  <div class="text-center"> <!-- Wrap image in div and add text-center class -->
    <img src="<?= BASEURL ?>/img/pcrlogo.png" alt="" class="img-fluid" style="" />
  </div>
  <form action="<?= BASEURL; ?>/Prestasi/insertData" method="POST" enctype="multipart/form-data">
    <div class="container d-flex justify-content-center align-items-center">
      <div class="card p-4">
        <div class="card-title text-center">
          <h3 class="fw-semibold mb-4">Masukkan Prestasi Mahasiswa</h3>
        </div>
        <div class="row">
          <!-- input id -->
          <div class="col-lg-12 col-sm-3">
            <input class="" type="hidden" name="id_prestasi">
          </div>
          <div class="col-lg-12 col-sm-3">
            <input class="" type="hidden" name="id_mahasiswa" value="<?php echo $data["data"]["id_mahasiswa"] ?>">
          </div>
          <!-- input id -->
          <div class="col-lg-3 col-sm-3 mb-3">
            <label class="form-label">Nama Mahasiswa</label>
            <input type="text" class="form-control " name="nama_lengkap" placeholder="Nama Mahasiswa" value="<?php echo $data["data"]["nama_lengkap"] ?>" />
          </div>
          <div class="col-lg-3 col-sm-3 mb-3">
            <label class="form-label">NIM</label>
            <input type="text" class="form-control" name="nim" placeholder="NIM Mahasiswa" value="<?php echo $data["data"]["nim"] ?>" />
          </div>
          <div class="col-lg-3 col-sm-3 mb-3">
            <label class="form-label">Angkatan</label>
            <input type="text" class="form-control" name="angkatan" inputmode="numeric" onKeyPress="if(this.value.length==2) return false;" placeholder="Generasi Mahasiswa" value="<?php echo $data["data"]["angkatan"] ?>" />
          </div>
          <div class="col-lg-3 col-sm-3 mb-3">
            <label class="form-label">Kelas</label>
            <input type="text" class="form-control" name="kelas" placeholder="kelas" value="<?php echo $data["data"]["kelas"] ?>" />
          </div>
          <div class="col-lg-3 col-sm-3 mb-3">
            <label class="form-label">Nama Prestasi</label>
            <input type="text" class="form-control" name="nama_prestasi" placeholder="Cth: Basket Cup" />
          </div>
          <div class="col-lg-3 col-sm-3  mb-3">
            <label class="form-label">Tanggal</label>
            <input type="text " name="tanggal" class="form-control" placeholder="Tanggal Prestasi" onfocus="this.type='date'" onblur="this.type='text'">
          </div>
          <div class="col-lg-3 col-sm-3 mb-3">
            <label class="form-label">Program Studi</label>
            <input type="text" class="form-control " name="prodi" placeholder="" value="<?php echo $data["data"]["prodi"] ?>" />
          </div>
          <div class="col-lg-3 col-sm-3 mb-3">
            <label class="form-label">Tingkat Prestasi</label>
            <select class="form-select" id="inputGroupSelect03" name="tingkat">
              <option disabled selected> - </option>
              <option value="Internasional">International</option>
              <option value="Nasional">Nasional</option>
              <option value="Lokal">Lokal</option>
            </select>
          </div>
          <div class="col-lg-3 col-sm-3 mb-3">
            <label class="form-label">Juara</label>
            <input type="text" class="form-control " name="juara" placeholder="EX: Juara 1" />
          </div>
          <div class="col-lg-3 col-sm-3 mb-3">
            <label class="form-label">Kategori Prestasi</label>
            <select class="form-select" id="inputGroupSelect02" name="kategori">
              <option disabled selected> - </option>
              <option value="Akademik">Akademik</option>
              <option value="Non-Akademik">Non-Akademik</option>
            </select>
          </div>
          <div class="col-lg-3 col-sm-3 mb-3">
            <label class="form-label">Penyelenggara</label>
            <input class="form-control" type="text" name="penyelenggara" placeholder="Cth: BEM">
          </div>
          <div class="col-lg-3  col-sm-3 mb-3">
            <label class="form-label">Tempat</label>
            <input class="form-control" type="text" name="tempat" placeholder="Cth: Gor PCR">
          </div>
          <!-- Upload File -->
          <div class="col-lg-6 col-sm-3 mb-3">
            <div class="d-flex align-items-center">
              <label for="" class="" style="font-weight:500;">Setifikat</label>
              <input class="form-control" type="file" id="formFile" name="sertifikat">
            </div>
          </div>
          <!-- Upload File -->
          <div class="col-lg-6 col-sm-3 mb-3">
            <div class="d-flex align-items-center">
              <label for="" class="" style="font-weight:500;">Dokumentasi</label>
              <input class="form-control" type="file" id="formFile" name="dokumentasi">
            </div>
          </div>
        </div>
        <div class="d-flex justify-content-end mt-3">
          <button id="kirim" type="submit" class="btn btn-primary rounded px-5 py-2 fw-bold" style="letter-spacing: 1px;">KIRIM</button>
        </div>
      </div>
    </div>
  </form>
</body>

</html>