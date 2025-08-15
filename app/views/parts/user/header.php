<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- css bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">

    <!-- css bootstrap -->

    <title><?= $data['judul'] ?> | Sistem Prestasi</title>
    <!-- font google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="<?= BASEURL; ?>/img/favicon/favicon.ico" type="image/x-icon" />
    <link rel="shortcut icon" href="<?= BASEURL; ?>/img/favicon/favicon.png" type="image/png" />
    <!-- font google -->
    <style>
        html,
        body {
            /* Menghapus Scroll Vertical */
            /* overflow-y: hidden; */
            font-family: 'Open Sans', sans-serif;
            /* position: relative; */
        }

        .table-striped tbody tr:nth-child(even) {
            background-color: #003A56 !important;
            /* Change this to the desired color for even rows */
        }

        #navbar {
            background-color: transparent;
            box-shadow: 10px 5px 5px rgba(0, 0, 0, 0.058);
        }

        #footer {
            background-color: #4F709C !important;
        }


        /* .content {
            flex: 1;
        } */

        footer {
            background-color: #ff0000;
            /* Customize your footer background color */
            /* padding: 10px; */
            width: 100%;
        }



        @keyframes identifier {
            from {
                opacity: 0;
                transform: scale();

            }

            to {
                transformX: translateY(0);
            }
        }

        #contain {
            box-shadow: 10px 10px 10px 10px rgba(0, 0, 0, 0.058);
            animation-name: identifier;
            animation-duration: 2s;
            animation-timing-function: ease-out;
            animation-delay: 0s;
            animation-iteration-count: 1;
            animation-direction: normal;
            animation-fill-mode: none;
        }

        @media (max-width: 767px) {
            .img-fluid {
                width: 75%;
            }
        }

        @media (min-width: 768px) and (max-width: 2000px) {
            .img-fluid {
                width: 25%;
            }
        }

        @media (min-height: 1000px) and (max-height: 2000px) {
            .img-fluid {
                width: 55%;
            }
        }
    </style>
</head>

<body>
    <?php $id = 1; ?>
    <!-- bagian navbar -->
    <nav class="navbar navbar-expand-lg" id="navbar">
        <div class="container">
            <img src="<?= BASEURL; ?>/img/pcrlogo.png" alt="" style="width: 200px;">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarScroll">
                <ul class="navbar-nav m-auto mb-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
                    <li class="nav-item">
                        <a class="nav-link active fw-bold " aria-current="page" href="<?= BASEURL; ?>/Prestasi" style="color: #003A56;">BERANDA</a>
                    </li>

                    <div class="dropdown-center">
                        <button class="btn dropdown-toggle fw-bold" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #003A56;">
                            PRESTASI
                        </button>
                        <ul class="dropdown-menu" id="dropdown">
                            <li><a class="dropdown-item fw-semibold" href="<?= BASEURL; ?>/Prestasi/TambahData">Individu</a></li>
                            <li><a class="dropdown-item fw-semibold" href="<?= BASEURL; ?>/Prestasi/kelompok">Kelompok</a></li>
                        </ul>
                    </div>
                    <li class="nav-item">
                        <a id="historynav" class="nav-link active fw-bold" aria-current="page" href="<?= BASEURL; ?>/Prestasi/History" style="color: #003A56;">HISTORY</a>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <div class="dropdown">
                        <a class="btn btn-outline-primary dropdown-toggle text-dark" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-weight: 600;">
                            <img src="<?= BASEURL; ?>/img/user.jpg" alt="" class="rounded-circle" style="width: 30px; margin-right: 10px;">
                            <?= $data['nama']['nama_lengkap']; ?>
                        </a>

                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= BASEURL ?>/Prestasi/Profile">Profile</a></li>
                            <li><a class="dropdown-item" href="<?= BASEURL ?>/Prestasi/logout">Logout</a></li>
                        </ul>
                    </div>
                </form>
            </div>
        </div>
    </nav>
    <!-- bagian navbar -->
</body>

</html>