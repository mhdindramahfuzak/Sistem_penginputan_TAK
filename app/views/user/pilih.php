<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- css bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <!-- css bootstrap -->
    <title>Pilih</title>
    <style>
        body {
            overflow-y: hidden;
        }
        #navbar {
            background-color: transparent;
            box-shadow: 10px 5px 5px rgba(0, 0, 0, 0.058);
        }

        #footer {
      background-color: #4F709C;
    }
    </style>
</head>

<body>
    <!-- bagian navbar -->
    <nav class="navbar navbar-expand-lg" id="navbar">
        <div class="container">
            <img src="../../img/pcrlogo.png" alt="" style="width: 200px;">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarScroll">
                <ul class="navbar-nav m-auto mb-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
                    <li class="nav-item">
                        <a class="nav-link active mx-5 fw-bold " aria-current="page" href="beranda.html"
                            style="color: #003A56;">BERANDA</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active mx-5 fw-bold" aria-current="page" href="inputprestasi.html"
                            style="color: #003A56;">UPLOAD PRESTASI</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active mx-5 fw-bold" aria-current="page" href="LihatUploadMhs.html"
                            style="color: #003A56;">HISTORY</a>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <div class="dropdown">
                        <a class="btn btn-outline-primary dropdown-toggle text-dark" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false" style="font-weight: 600;"">
                        <img src="../../img/user.jpg" alt="" class="rounded-circle"
                            style="width: 30px; margin-right: 10px;">
                            Azzura Lazuardy
                        </a>

                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">History</a></li>
                            <li><a class="dropdown-item" href="#">Logout</a></li>
                        </ul>
                    </div>
                </form>
            </div>
        </div>
    </nav>
    <!-- bagian navbar -->
    <div class="container row justify-content-lg-center w-25 border shadow rounded-5 p-4 card-body"
        style="margin-top: 11%; margin-left: 38%; margin-bottom: 10%;">
        <div class="container text-center card-header ">
            <h1 class="h1 display-6 border-bottom border-3 border-black my-2">Pilih Jenis Prestasi</h1>
        </div>
        <div class="text-center my-5 col-lg-6 col-sm-1">
            <h1 class=" btn btn-lg   btn-light border-black" style="width: 150px !important;">Individu</h1>
        </div>
        <div class=" text-center my-5  col-lg-6 col-sm-10">
            <h1 class=" btn btn-lg btn-light border-black " style="width: 150px !important;">Kelompok</h1>
        </div>
    </div>
 <!-- bagian footer -->
 <footer id="footer" class="text-center text-white position-absolute w-100 fixed-bottom " style="padding-top: 20px; padding-bottom: 10px;">
    <p style="margin-top: 20px;">Sistem Pencatatan Prestasi | <a href="https://pcr.ac.id/"
            style="text-decoration: none; color: white;">PCR</a> @ 2023</p>
</footer>
<!-- bagian footer -->
</body>

</html>