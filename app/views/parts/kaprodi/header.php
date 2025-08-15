<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= $data['judul']; ?> | Sistem Prestasi</title>

    <!-- css me -->
    <link rel="stylesheet" href="<?= BASEURL; ?>/dist/assets/css/main/app.css" />
    <link rel="stylesheet" href="<?= BASEURL; ?>/dist/assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css" />
    <link rel="stylesheet" href="<?= BASEURL; ?>/dist/assets/css/pages/datatables.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <!-- css me -->

    <link rel="shortcut icon" href="<?= BASEURL; ?>/img/favicon/favicon.ico" type="image/x-icon" />
    <link rel="shortcut icon" href="<?= BASEURL; ?>/img/favicon/favicon.png" type="image/png" />
    <link rel="stylesheet" href="<?= BASEURL; ?>/dist/assets/css/shared/iconly.css" />

    <?php $id = 1; ?>
    <div id="sidebar" class="active">
        <div class="sidebar-wrapper active">
            <div class="sidebar-header position-relative">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="logo">
                        <a href="<?= BASEURL; ?>/Kaprodi/index"><img src="<?= BASEURL; ?>/img/pcrlogo.png" alt="Logo" srcset="" style="width: 180px; height: 75px" /></a> <img src="<?= BASEURL; ?>/img/logo-psti.png" alt="Logo" srcset="" style="width: 47px; height: 50px;" >
                    </div>
                    <div class="sidebar-toggler x">
                        <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                    </div>
                </div>
            </div>
            <div class="sidebar-menu">
                <ul class="menu">
                    <li class="sidebar-title">Main Menu</li>
                    <hr />

                    <li class="sidebar-item">
                        <a href="<?= BASEURL; ?>/Kaprodi" class="sidebar-link">
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="<?= BASEURL; ?>/Kaprodi/Verifikasi" class="sidebar-link">
                            <i class="bi bi-file-check-fill"></i>
                            <span>Verifikasi Data</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="<?= BASEURL; ?>/Kaprodi/Riwayat" class="sidebar-link">
                            <i class="bi bi-person-lines-fill"></i>
                            <span>Riwayat Verifikasi</span>
                        </a>
                    </li>
                    <hr />
                </ul>
            </div>
        </div>
    </div>
</head>