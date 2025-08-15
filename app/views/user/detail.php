<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- link css bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" />
    <link rel="stylesheet" href="<?= BASEURL; ?>/dist/assets/css/shared/iconly.css" />
    <style>
        .table td:first-child {
            padding-right: 15px;
            /* Atur jarak antara teks "Nama" dengan titik dua (:) */
        }
    </style>

    <style>
        /* Style the Image Used to Trigger the Modal */
        #myImg {
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        #myImg:hover {
            opacity: 0.7;
        }

        /* The Modal (background) */
        .modal {
            display: none;
            /* Hidden by default */
            position: fixed;
            /* Stay in place */
            z-index: 1;
            /* Sit on top */
            padding-top: 100px;
            /* Location of the box */
            left: 0;
            top: 0;
            width: 100%;
            /* Full width */
            height: 100%;
            /* Full height */
            overflow: auto;
            /* Enable scroll if needed */
            background-color: rgb(0, 0, 0);
            /* Fallback color */
            background-color: rgba(0, 0, 0, 0.5);
            /* Black w/ opacity */
        }

        /* Modal Content (Image) */
        .modal-content {
            margin: auto;
            display: block;
            width: 100%;
            max-width: 700px;
        }

        /* Caption of Modal Image (Image Text) - Same Width as the Image */
        #caption {
            margin: auto;
            display: block;
            width: 80%;
            max-width: 700px;
            text-align: center;
            color: #ccc;
            padding: 10px 0;
            height: 150px;
        }

        /* Add Animation - Zoom in the Modal */
        .modal-content,
        #caption {
            animation-name: zoom;
            animation-duration: 0.6s;
        }

        @keyframes zoom {
            from {
                transform: scale(0)
            }

            to {
                transform: scale(1)
            }
        }

        /* The Close Button */
        .close {
            position: absolute;
            top: 15px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            transition: 0.3s;
        }

        .close:hover,
        .close:focus {
            color: #bbb;
            text-decoration: none;
            cursor: pointer;
        }


        /* 100% Image Width on Smaller Screens */
        @media only screen and (max-width: 700px) {
            .modal-content {
                width: 90%;
            }
        }
    </style>
    <!-- link css bootstrap -->

    <!-- link js preview foto sertif & dokum -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
    <!-- link js preview foto sertif & dokum -->
    <title>Document</title>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center my-5">
            <div class="col-sm-8 ">
                <!-- Atur ukuran kolom sesuai kebutuhan -->
                <div class="card my-lg-5">
                    <h5 class="card-header" style="font-weight: 600;">Detail Prestasi Mahasiswa</h5>
                    <div class="card-body  table-responsive my-1">
                        <table class="table  nowrap" style="font-weight: 600 !important;">
                            <tr class="align-middle">
                                <td>Nama</td>
                                <td>:</td>
                                <td><?= $data['data']['nama_lengkap'] ?></td>
                            </tr>
                            <tr class="align-middle">
                                <td>Nim</td>
                                <td>:</td>
                                <td><?= $data['data']['nim'] ?></td>
                            </tr>
                            <tr class="align-middle">
                                <td>Prodi Mahasiswa</td>
                                <td>:</td>
                                <td>D4 <?= $data['data']['prodi'] ?></td>
                            </tr>
                            <tr class="align-middle">
                                <td>Generasi Mahasiswa</td>
                                <td>:</td>
                                <td>Generasi <?= $data['data']['angkatan'] ?></td>
                            </tr>
                            <tr class="align-middle">
                                <td>Kelas</td>
                                <td>:</td>
                                <td><?= $data['data']['kelas'] ?></td>
                            </tr>
                            <tr class="align-middle">
                                <td>Nama Perlombaan</td>
                                <td>:</td>
                                <td><?= $data['data']['nama_prestasi'] ?></td>
                            </tr>
                            <tr class="align-middle">
                                <td>Kategori Perlombaan</td>
                                <td>:</td>
                                <td><?= $data['data']['kategori'] ?></td>
                            </tr>
                            <tr class="align-middle">
                                <td>Pencapaian Perlombaan</td>
                                <td>:</td>
                                <td><?= $data['data']['juara'] ?></td>
                            </tr>
                            <tr class="align-middle">
                                <td>Tingkatan Perlombaan</td>
                                <td>:</td>
                                <td><?= $data['data']['tingkat'] ?></td>
                            </tr>

                            <tr class="align-middle">
                                <td>Sertifikat</td>
                                <td>:</td>
                                <td>
                                    <img id="myImg1" src="<?= BASEURL ?>/<?= $data['data']['sertifikat'] ?>" width="200px" height="140px" alt="">
                                </td>
                            </tr>
                            <tr class="align-middle">
                                <td>Dokumentasi</td>
                                <td>:</td>
                                <td>
                                    <img id="myImg2" src="<?= BASEURL ?>/<?= $data['data']['dokumentasi'] ?>" width="200px" height="140px" alt="">
                                </td>
                            </tr>

                        </table>
                        <div class="text-start">
                            <a href="<?= BASEURL ?>/Prestasi/History" class="btn btn-secondary px-3">Kembali</a>
                        </div>

                        <?php
                        if ($data['data']['status'] == 'Diterima') {
                        ?>
                            <div class="text-end">

                                <a href="<?= BASEURL ?>/Prestasi/pdf/<?= $data['data']['id_prestasi'] ?>" class="btn btn-danger px-3 align-middle"><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-file-earmark-pdf-fill" viewBox="0 0 20 20">
                                        <path d="M5.523 12.424c.14-.082.293-.162.459-.238a7.878 7.878 0 0 1-.45.606c-.28.337-.498.516-.635.572a.266.266 0 0 1-.035.012.282.282 0 0 1-.026-.044c-.056-.11-.054-.216.04-.36.106-.165.319-.354.647-.548zm2.455-1.647c-.119.025-.237.05-.356.078a21.148 21.148 0 0 0 .5-1.05 12.045 12.045 0 0 0 .51.858c-.217.032-.436.07-.654.114zm2.525.939a3.881 3.881 0 0 1-.435-.41c.228.005.434.022.612.054.317.057.466.147.518.209a.095.095 0 0 1 .026.064.436.436 0 0 1-.06.2.307.307 0 0 1-.094.124.107.107 0 0 1-.069.015c-.09-.003-.258-.066-.498-.256zM8.278 6.97c-.04.244-.108.524-.2.829a4.86 4.86 0 0 1-.089-.346c-.076-.353-.087-.63-.046-.822.038-.177.11-.248.196-.283a.517.517 0 0 1 .145-.04c.013.03.028.092.032.198.005.122-.007.277-.038.465z" />
                                        <path fill-rule="evenodd" d="M4 0h5.293A1 1 0 0 1 10 .293L13.707 4a1 1 0 0 1 .293.707V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2zm5.5 1.5v2a1 1 0 0 0 1 1h2l-3-3zM4.165 13.668c.09.18.23.343.438.419.207.075.412.04.58-.03.318-.13.635-.436.926-.786.333-.401.683-.927 1.021-1.51a11.651 11.651 0 0 1 1.997-.406c.3.383.61.713.91.95.28.22.603.403.934.417a.856.856 0 0 0 .51-.138c.155-.101.27-.247.354-.416.09-.181.145-.37.138-.563a.844.844 0 0 0-.2-.518c-.226-.27-.596-.4-.96-.465a5.76 5.76 0 0 0-1.335-.05 10.954 10.954 0 0 1-.98-1.686c.25-.66.437-1.284.52-1.794.036-.218.055-.426.048-.614a1.238 1.238 0 0 0-.127-.538.7.7 0 0 0-.477-.365c-.202-.043-.41 0-.601.077-.377.15-.576.47-.651.823-.073.34-.04.736.046 1.136.088.406.238.848.43 1.295a19.697 19.697 0 0 1-1.062 2.227 7.662 7.662 0 0 0-1.482.645c-.37.22-.699.48-.897.787-.21.326-.275.714-.08 1.103z" />
                                    </svg> Cetak Surat Pengajuan</a>
                            </div>


                        <?php } else if ($data['data']['status'] == 'Diproses' && $data['data']['status'] == 'Ditolak') {
                        ?>
                            <a href="<?= BASEURL ?>/Prestasi/History" class="btn btn-secondary mt-4">Kembali</a>
                            <button class="invisible"><a href="<?= BASEURL ?>/Prestasi/pdf" class="btn btn-danger"><i class="bi bi-file-earmark-pdf-fill"></i>/a></button>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <div id="myModal" class="modal">

        <!-- The Close Button -->
        <span class="close">&times;</span>

        <!-- Modal Content (The Image) -->
        <img class="modal-content" id="img01">

        <!-- Modal Caption (Image Text) -->
        <div id="caption"></div>
    </div>

    <div id="myModal" class="modal">

        <!-- The Close Button -->
        <span class="close">&times;</span>

        <!-- Modal Content (The Image) -->
        <img class="modal-content" id="img02">

        <!-- Modal Caption (Image Text) -->
        <div id="caption"></div>
    </div>
</body>

<script>
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("myImg1");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function() {
        modal.style.display = "block";
        modalImg.src = this.src;
        captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modal.style.display = "none";
    }
</script>

<script>
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("myImg2");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function() {
        modal.style.display = "block";
        modalImg.src = this.src;
        captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modal.style.display = "none";
    }
</script>

<script>
    $(function() {

        $('.tombolTambahData').on('click', function() {
            $('formModalLabel').html('Tambah Data Mahasiswa');
            $('.modal-footer button[type=submit]').html('Tambah Data');
        })

        $('.tampilModalUbah').on('click', function() {
            var id = $(this).data('id');
            $('#formModalLabel').html('Ubah Data Mahasiswa');
            $('.modal-footer button[type=submit]').html('Ubah Data');
            $('.modal-body form').attr('action', 'http://localhost/sistemPrestasi/public/Prestasi/ubah');

            // Panggil fungsi AJAX untuk mendapatkan data
            getUbahData(id);
            const id = $(this).data('id');

            $.ajax({
                url: 'http://localhost/sistemPrestasi/public/Prestasi/getubah',
                data: {
                    id: id
                },
                method: 'post',
                dataType: 'json',
                success: function(data) {
                    // Lakukan sesuatu dengan data yang diterima, misalnya mengisi nilai pada form
                    $('#nama').val(data.nama);
                    $('#tanggal').val(data.tanggal);
                    $('#tingkat').val(data.tingkat);
                    $('#juara').val(data.juara);
                    $('#kategori').val(data.kategori);
                    $('#penyelenggara').val(data.penyelenggara);
                    $('#tempat').val(data.tempat);
                    $('#sertifikat').val(data.sertifikat);
                    $('#piagam').val(data.piagam);
                    $('#id').val(data.id);
                },
                error: function() {
                    // Handle jika terjadi error dalam permintaan AJAX
                    alert("Terjadi kesalahan dalam permintaan data.");
                }
            });
        });
    });
</script>

</html>