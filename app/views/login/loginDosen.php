<?php
$server = "localhost";
$username = "root";
$password = "";
$db = "sistemprestasi";

$koneksi = mysqli_connect($server, $username, $password, $db);

require_once "vendor/autoload.php";

// init configuration
$clientID = '815999352863-1a1qlpjc37tb1v5200qo9emohv1lnoao.apps.googleusercontent.com';
$clientSecret = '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';
$redirectUri = "http://localhost/sistemPrestasi/public/Prestasi";

// create Client Request to access Google API
$client = new Google_Client();
$client->setClientId($clientID);
$client->setClientSecret($clientSecret);
$client->setRedirectUri($redirectUri);
$client->addScope("email");
$client->addScope("profile");

if (isset($_GET['code'])) {
    // Fetch the access token using the authorization code
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

    if (isset($token['error'])) {
        // Handle error if login fails
        header('Location: login.php');
        exit;
    }

    // Fetch user data from the Google account
    $client->setAccessToken($token);
    $google_oauth = new Google_Service_Oauth2($client);
    $google_account_info = $google_oauth->userinfo->get();
    $user_info = [
        'email' => $google_account_info['email'],
        'first_name' => $google_account_info['given_name'],
        'last_name' => $google_account_info['family_name'],
        'gender' => $google_account_info['gender'],
        'nama_lengkap' => $google_account_info['name'],
        'picture' => $google_account_info['picture'],
        'verifiedEmail' => $google_account_info['verified_email'],
        'token' => $google_account_info['id'],
    ];

    // Check if the user already exists in the database
    $email = mysqli_real_escape_string($koneksi, $user_info['email']);
    $sql = "SELECT * FROM mahasiswa WHERE email = '$email'";
    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) > 0) {
        // User already exists, log them in
        $user_data = mysqli_fetch_assoc($result);
        $_SESSION['id'] = $user_data['id_mahasiswa'];
        $_SESSION['token'] = $user_data['token'];
        // Redirect to your dashboard or home page
        header('Location: ' . BASEURL . '/Prestasi');
    } else {
        // User does not exist, create a new record
        $token = mysqli_real_escape_string($koneksi, $user_info['token']);
        $nama_lengkap = mysqli_real_escape_string($koneksi, $user_info['nama_lengkap']);
        $email = mysqli_real_escape_string($koneksi, $user_info['email']);

        $sql = "INSERT INTO mahasiswa (id_mahasiswa, token, nama_lengkap, email) VALUES ('', '$token', '$nama_lengkap', '$email')";

        $result = mysqli_query($koneksi, $sql);

        if ($result) {
            // New user created successfully, log them in
            $_SESSION['id'] = mysqli_insert_id($koneksi);
            $_SESSION['token'] = $token;
            // Redirect to your dashboard or home page
            header('Location: ' . BASEURL . '/Prestasi');
        } else {
            // Handle error if user creation fails
            die("Error executing INSERT query: " . mysqli_error($koneksi));
            header('Location: login.php');
        }
    }
}

$login_url = $client->createAuthUrl();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Masuk | Sistem Prestasi</title>

    <link rel="shortcut icon" href="<?= BASEURL; ?>/img/favicon/favicon.png" type="image/png" />
    <!-- link css bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" />
    <!-- link css bootstrap -->

    <!-- css me -->
    <style>
        /* Responsive Buat Handphone */
        @media only screen and (max-width: 600px) {
            #animasiLogin {
                width: 65vw !important;

            }

            .logoPCR {
                width: 60% !important;

            }



        }

        @media screen and (min-device-width: 601px) and (max-device-width: 688px) {
            .logoPCR {
                margin-top: 15% !important;
                width: 45% !important;
            }

            #footer {
                position: static !important;
            }

        }

        @media screen and (min-device-width: 689px) and (max-device-width: 769px) {
            .logoPCR {
                margin-top: 8%;
                width: 45% !important;
            }

            #footer {
                position: static !important;
            }

        }

        @media screen and (min-device-width: 770px) and (max-device-width: 1010px) {
            .logoPCR {
                margin-top: 13% !important;
                width: 45% !important;
            }

            #footer {
                position: static !important;
            }

        }

        @media screen and (min-device-width: 1011px) and (max-device-width: 1535px) {
            .logoPCR {

                width: 415% !important;
            }

            #footer {
                margin-top: 12% !important;
                position: fixed !important;
            }

        }




        .line {
            position: relative;
            height: 1px;
            width: 100%;
            margin: 22px 0;
            background-color: #d4d4d4;
        }

        .line::before {
            content: 'atau';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #fff;
            color: #232836;
            padding: 0 15px;
        }
    </style>
    <!-- css me -->
</head>

<body>

    <div class="container my-lg-5">

    </div>
    <!-- logo pcr -->
    <div class="text-center position-relative">
        <img class="logoPCR" src="<?= BASEURL ?>/img/pcrlogo.png" alt="" style="width: 25%;" />
    </div>
    <!-- logo pcr -->

    <!-- form masuk web -->
    <form action="<?= BASEURL ?>/Login/regis" method="POST">
        <div class="container d-flex justify-content-center align-items-center min-vh-200">
            <div class="row border rounded-4 p-3 bg-white shadow box-area">
                <div class="col-md-6 rounded-4 d-flex justify-content-center align-items-center flex-column left-box">
                    <img id="animasiLogin" src="<?= BASEURL ?>/img/login-animate.png" alt="" style="width: 40vw" class="img-fluid" />
                </div>

                <div class="col-md-6 right-box">
                    <h2 class="text-center mt-3"><strong>Masuk</strong></h2>

                    <div class="col-12">
                        <?php Flasher::flash(); ?>
                    </div>

                    <!-- input email -->
                    <div class="form-floating mb-3 mt-3">
                        <input type="email" class="form-control" id="floatingInput" placeholder="nama@mahasiswa.pcr.ac.id" name='email' required />
                        <label for="floatingInput">Email</label>
                    </div>
                    <!-- input email -->

                    <!-- input password -->
                    <div class="form-floating">
                        <input type="password" class="form-control" id="floatingPassword" placeholder="Password" name='password' required />
                        <label for="floatingPassword">Password</label>
                    </div>
                    <!-- input password -->

                    <!-- garis lurus -->
                    <div class="border mt-4"></div>
                    <!-- garis lurus -->

                    <!-- tombol masuk -->
                    <button type="submit" name="login" class="btn btn-outline-primary col-12 mt-4">Masuk</button>
                    <!-- tombol masuk -->

                    <!-- garis atau -->
                    <div class="line"></div>
                    <!-- garis atau -->

                    <!-- tombol login google -->
                    <div class="text-center mt-3">
                        <a href="<?= $login_url  ?>" class="btn btn-primary col-12">
                            <img src="<?= BASEURL ?>/img/google-logo.png" alt="" style="width: 20px; margin-right: 5px; margin-bottom: 3px" /> Masuk dengan Google
                        </a>
                    </div>
                    <!-- tombol login google -->

                    <!-- info belum punya akun -->
                    <p class="text-center mt-2">Belum memiliki akun? <a href="<?= BASEURL ?>/login/regisDosen" style="text-decoration: none">Buat akun</a></p>
                    <!-- info belum punya akun -->
                </div>
            </div>
        </div>
    </form>
    <!-- form masuk web -->

    <!-- footer -->
    <footer id="footer" class="text-center position-relative w-100 fixed-bottom " style="margin-top: 10%;">
        <p class="text-secondary">
            Sistem Pencatatan Prestasi |
            <a href="https://pcr.ac.id/" style="text-decoration: none" class="text-secondary" target="_blank">PCR</a>
            @ 2023
        </p>
    </footer>
    <!-- footer -->

    <!-- link js bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js" integrity="sha384-fbbOQedDUMZZ5KreZpsbe1LCZPVmfTnH7ois6mU1QK+m14rQ1l2bGBq41eYeM/fS" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
    <!-- link js bootstrap -->
</body>

</html>