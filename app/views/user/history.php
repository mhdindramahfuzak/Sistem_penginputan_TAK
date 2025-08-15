<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>History Mahasiswa</title>


    <!-- css bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <!-- css bootstrap -->
    <link rel="stylesheet" href="views/parts/header.php">

</head>

<body>
    <!-- bagian content -->
    <div class="">
        <div class="card-header py-3">
            <div class="card-body container">
                <h3 class="text-center mt-5 mb-5 fw-semibold text-decoration-none">HISTORY PRESTASI MAHASISWA</h3>
                <div class="table-responsive" style="overflow-y: auto; max-height: 70vh;">
                    <table class="table table-striped table-bordered" id="dataTable" width="100%" cellspacing="0" style="background-color: #003A56;">
                        <thead class="" style="position: sticky;   top: 0; ">
                            <tr class="text-center">
                                <th><a style="font-weight: 500;"><strong>NO</strong></a></th>
                                <th><a style="font-weight: 500;"><strong>NAMA PRESTASI</strong></a></th>
                                <th><a style="font-weight: 500;"><strong>KATEGORI</strong></a></th>
                                <th><a style="font-weight: 500;"><strong>TANGGAL LOMBA</strong></a></th>
                                <th><a style="font-weight: 500;"><strong>STATUS</strong></a></th>
                                <th><a style="font-weight: 500;"><strong>AKSI</strong></a></th>
                            </tr>

                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            foreach ($data['data'] as $pre) :
                            ?>
                                <tr class="align-middle text-center fw-semibold">
                                    <td><?= $i++; ?></td>
                                    <td><?= $pre['nama_prestasi']; ?></td>
                                    <td><?= $pre['kategori']; ?></td>
                                    <td><?= $pre['tanggal']; ?></td>

                                    <td>
                                        <?php
                                        if ($pre['status'] == "Diproses") {
                                            echo '<div class="text-center"><button class="btn text-bg-warning fw-bold py-1 px-3 mb-2 mt-2">' . $pre["status"];
                                            ' </button></div>';
                                        } elseif ($pre['status'] == "Diterima") {
                                            echo '<div class="text-center"><button id="button" class="btn btn-success fw-bold py-1 px-3 mb-2 mt-2">' . $pre["status"];
                                            ' </button></div>';
                                        } else {
                                            echo '<div class="text-center"><button id="button" class="btn btn-danger fw-bold py-1 px-4 mb-2 mt-2" >' . $pre["status"];
                                            ' </button></div>';
                                        }

                                        ?>

                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <a href="<?= BASEURL; ?>/Prestasi/detail/<?= $pre['id_prestasi'] ?>" class="btn btn-info fw-bold text-white"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
                                                    <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z" />
                                                    <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z" />
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <!-- bagian content -->


        <!-- bagian footer -->


        <!-- bagian footer -->


</body>

</html>