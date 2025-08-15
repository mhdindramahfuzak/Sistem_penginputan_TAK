<!DOCTYPE html>
<html lang="en">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>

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
        z-index: 999;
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
                                    <td><strong>NIM</strong></td>
                                    <td><strong>:</strong></td>
                                    <td><strong><?= $data['data']['nim'] ?></strong></td>
                                </tr>
                                <tr>
                                    <td><strong>NAMA PERLOMBAAN</strong></td>
                                    <td><strong>:</strong></td>
                                    <td><strong><?= $data['data']['nama_prestasi'] ?></strong></td>
                                </tr>
                                <tr>
                                    <td><strong>PENYELENGGARA PERLOMBAAN</strong></td>
                                    <td><strong>:</strong></td>
                                    <td><strong><?= $data['data']['penyelenggara'] ?></strong></td>
                                </tr>
                                <tr>
                                    <td><strong>TINGKATAN PERLOMBAAN</strong></td>
                                    <td><strong>:</strong></td>
                                    <td><strong><?= $data['data']['tingkat'] ?></strong></td>
                                </tr>
                                <tr>
                                    <td><strong>PENCAPAIAN PERLOMBAAN</strong></td>
                                    <td><strong>:</strong></td>
                                    <td><strong><?= $data['data']['juara'] ?></strong></td>
                                </tr>
                                <tr>
                                    <td><strong>KATEGORI PRESTASI</strong></td>
                                    <td><strong>:</strong></td>
                                    <td><strong><?= $data['data']['kategori'] ?></strong></td>
                                </tr>
                                <tr>
                                    <td><strong>GENERASI MAHASISWA</strong></td>
                                    <td><strong>:</strong></td>
                                    <td><strong>Generasi <?= $data['data']['angkatan'] ?></strong></td>
                                </tr>
                                <tr>
                                    <td><strong>PRODI MAHASISWA</strong></td>
                                    <td><strong>:</strong></td>
                                    <td><strong><?= $data['data']['prodi'] ?></strong></td>
                                </tr>
                                <tr>
                                    <td><strong>TANGGAL PERLOMBAAN</strong></td>
                                    <td><strong>:</strong></td>
                                    <td><strong><?= $data['data']['tanggal'] ?></strong></td>
                                </tr>
                                <tr>
                                    <td><strong>DOKUMENTASI</strong></td>
                                    <td><strong>:</strong></td>
                                    <td><strong><img id="myImg1" src="<?= BASEURL ?>/<?= $data['data']['dokumentasi'] ?>" width="150px" height="100px" alt=""></strong></td>
                                </tr>
                                <tr>
                                    <td><strong>SERTIFIKAT</strong></td>
                                    <td><strong>:</strong></td>
                                    <td><strong><img id="myImg2" src="<?= BASEURL ?>/<?= $data['data']['sertifikat'] ?>" width="150px" height="100px" alt=""></strong></td>
                                </tr>
                            </tbody>
                        </table>
                        <a href="<?= BASEURL; ?>/Admin/Verifikasi" class="btn btn-secondary mt-3">Kembali</a>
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


</html>