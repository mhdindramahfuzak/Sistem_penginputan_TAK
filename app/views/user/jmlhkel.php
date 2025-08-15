<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Document</title>
  <!-- link css bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" />
  <!-- link css bootstrap -->
  <link rel="stylesheet" href="views/parts/header.php">
  <style>
    .hidden-input {
      display: none;
    }
  </style>
</head>

<body>
  <div class="container" style="margin-top: 200px;"></div>
  <form action="<?= BASEURL ?>/Prestasi/TambahDataKelompok" method="POST">
    <div class="container-fluid d-flex justify-content-center align-content-center ">
      <div class="card">
        <div class="card-header">
          <p class="fw-semibold">Masukkan Jumlah Anggota Kelompok</p>
        </div>
        <div class="card-body">
          <a id="tambahInputBtn" class="btn btn-primary mb-3">Tambah Mahasiswa + </a>
          <a id="hapusInputBtn" class="btn btn-danger mb-3">Hapus Baris x</a>
          <div class="row">
            <div class="col-lg-12 " id="inputcontainer">
              <input type="text" class="form-control" name="nim1" placeholder="NIM Mahasiswa" />
            </div>
          </div>
        </div>
        <div class="d-flex justify-content-end mt-5">
          <button class="btn btn-primary px-4 " type="submit">Kirim</button>
        </div>
      </div>

  </form>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script>
    // Ambil referensi ke elemen tombol "Tambah Input"
    const tambahInputBtn = document.getElementById('tambahInputBtn');
    // Ambil referensi ke elemen div yang berisi input
    const inputContainer = document.getElementById('inputcontainer');

    // Berikan event listener pada tombol "Tambah Input"
    tambahInputBtn.addEventListener('click', function() {
      // Hitung jumlah input yang ada saat ini
      const jumlahInput = inputContainer.querySelectorAll('.form-control').length;
      total = jumlahInput + 1
      console.log('Total Kelompok', total + 1)
      // Buat elemen div baru dengan kelas "row"
      const newRow = document.createElement('div');
      newRow.className = 'row';

      // Buat elemen div baru dengan kelas "col-lg-12 mb-3"
      const newCol = document.createElement('div');
      newCol.className = 'col-lg-12';

      // Buat elemen input baru dengan kelas "form-control" dan atribut lainnya
      const newInput = document.createElement('input');
      newInput.type = 'text';
      newInput.className = 'form-control mt-3';
      newInput.placeholder = 'NIM Mahasiswa';
      newInput.name = `nim${jumlahInput + 1}`;

      // Tambahkan elemen input baru ke dalam div "col-lg-12 mb-3"
      newCol.appendChild(newInput);

      // Tambahkan elemen div "col-lg-12 mb-3" ke dalam div "row"
      newRow.appendChild(newCol);

      // Tambahkan elemen div "row" ke dalam div inputContainer
      inputContainer.appendChild(newRow);

      localStorage.setItem("sharedData", total);
    });
    // Berikan event listener pada tombol "Hapus Input"
    hapusInputBtn.addEventListener('click', function() {
      // Ambil referensi ke semua elemen input
      const inputFields = inputContainer.querySelectorAll('.form-control');
      // Jika jumlah input lebih dari 1, hapus input terakhir
      if (inputFields.length > 1) {
        inputFields[inputFields.length - 1].parentNode.parentNode.remove();
      }

      // Update the total variable and save it to localStorage
      const total = inputContainer.querySelectorAll('.form-control').length;
      localStorage.setItem('sharedData', total);
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
</body>

</html>