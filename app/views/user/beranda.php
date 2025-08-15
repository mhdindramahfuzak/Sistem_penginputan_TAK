<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda | Sistem Prestasi</title>


    <!-- css bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <!-- css bootstrap -->

    <!-- css me -->
    <style>
        body {
            overflow-x: hidden;
        }

        #navbar {
            background-color: transparent;
            box-shadow: 10px 5px 5px rgba(0, 0, 0, 0.058);
        }

        #footer {
            background-color: #4F709C;
        }

        @keyframes identifier {
            from {
                opacity: 0;
                transform: translateX(-900px);

            }

            to {
                transformX: translateX(0);
            }
        }



        @keyframes ButtonInputPrestasi {
            from {
                transform: translate(100px);
                opacity: 0;
            }

            to {}
        }

        .header1 {
            animation-name: identifier;
            animation-duration: 1s;
            animation-timing-function: ease-out;
            animation-delay: 0s;
            animation-iteration-count: 1;
            animation-direction: normal;
            animation-fill-mode: none;
        }

        .sub-header {
            /* animation: Nama durasi fungsitiming delay iterasi fill-mode */
            animation-name: identifier;
            animation-duration: 1.3s;
            animation-timing-function: ease-in-out;
            animation-delay: 0s;
            animation-iteration-count: 1;
            animation-direction: normal;
            animation-fill-mode: none;
        }

        #btnprestasi {
            animation-name: ButtonInputPrestasi;
            animation-duration: 1.4s;
            animation-timing-function: ease-in-out;
            animation-delay: 0s;
            animation-iteration-count: 1;
            animation-direction: normal;
            animation-fill-mode: none;


        }

        #berandanav:hover {
            background-color: rgb(202, 202, 202);
            border-radius: 7% !important;
            /* text-decoration: white */
            color: #005179 !important;
        }

        #uploadnav:hover {
            background-color: rgb(202, 202, 202);
            border-radius: 7% !important;
            /* text-decoration: white */
            color: #005179 !important;
        }

        #historinav:hover {
            background-color: rgb(202, 202, 202);
            border-radius: 7% !important;
            /* text-decoration: white */
            color: #005179 !important;
        }

        @media only screen and (max-width: 600px) {
            #mt-header {
                margin-top: 0% !important;
                margin-left: 0% !important;
            }

            #image-beranda {
                display: none;
            }

            .d-lg-flex {
                flex-direction: column-reverse;
                /* Ubah urutan tampilan pada ukuran layar kecil */
            }

            .col-lg-6 {
                order: 2;
                /* Ubah urutan tampilan pada ukuran layar kecil */
            }

            .col-sm-7 {
                order: 1;
                /* Ubah urutan tampilan pada ukuran layar kecil */
            }

            lottie-player {
                width: 300px;
                /* Ubah ukuran pada ukuran layar kecil */
                height: 250px;
                /* Ubah ukuran pada ukuran layar kecil */
            }

        }
    </style>

    <!-- css me -->


</head>

<body>
    <!-- <div class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Modal body text goes here.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div>
            </div>
        </div>
    </div> -->


    <!-- bagian content -->

    <div class="container-fluid mt-5 mb-4">
        <div id="contain-content" class="d-lg-flex">
            <div class="col-lg-6 col-sm-7 d-flex justify-content-start order-sm-2 order-md-2 " style="margin-top: 7%;">
                <lottie-player class="w-100 h-auto d-block" src="https://lottie.host/daef6461-7873-4489-b747-78b9e64c7675/a01CFCL3L2.json" background="Transparent" speed="1" style="width: 600px; height: 500px; max-width: 600px; max-height: 500px" direction="1" mode="normal" loop autoplay></lottie-player>
            </div>
            <div id="mt-header" class="col-lg-6 order-sm-1 order-md-1" style="margin-top: 13%; margin-left: 5%;">
                <h3 id="header-info" class="header1"><strong>Selamat Datang, <?= $data['nama']['nama_lengkap']; ?></strong></h3>
                <p id="subheader-info" class="sub-header col-lg-10 col-sm-12 col-xs-12 fw-medium " style="color: #64748b">Selamat datang di
                    Website Prestasi Politeknik
                    Caltex Riau,
                    tempat di mana semangat dan keberhasilan bertemu!
                    Kami percaya bahwa setiap individu memiliki potensi yang luar biasa
                    untuk meraih prestasi luar biasa pula. Momen ini adalah saatnya untuk
                    membangkitkan semangat dan menginspirasi diri Anda untuk mencapai puncak keberhasilan.
                </p>
                <a href="<?= BASEURL; ?>/Prestasi/TambahData" id="btnprestasi" class="btn btn-primary" style="font-weight: 600;">Input
                    Prestasi</a>
            </div>
        </div>
    </div>

    <!-- bagian content -->

</body>
<!-- js bootstrap -->

<!-- js me -->
<script>
    const myModal = document.getElementById('myModal')
    const myInput = document.getElementById('myInput')

    myModal.addEventListener('shown.bs.modal', () => {
        myInput.focus()
    })
</script>
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

<!-- js me -->

</body>

</html>