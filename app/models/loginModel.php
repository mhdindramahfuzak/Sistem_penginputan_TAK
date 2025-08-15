<?php

class loginModel extends database
{
    private $db;

    function __construct()
    {
        $this->db = new database();
    }


    // function logoutMahasiswa()
    // {
    //     session_start();

    //     if (!isset($_SESSION['token'])) {
    //         header('Location: index.php?');
    //         exit;
    //     }

    //     require('index.php?');
    //     $client = new Google_Client();
    //     $client->setAccessToken($_SESSION['token']);
    //     # Revoking the google access token
    //     $client->revokeToken();

    //     # Deleting the session that we stored
    //     $_SESSION = array();

    //     if (ini_get("session.use_cookies")) {
    //         $params = session_get_cookie_params();
    //         setcookie(
    //             session_name(),
    //             '',
    //             time() - 42000,
    //             $params["path"],
    //             $params["domain"],
    //             $params["secure"],
    //             $params["httponly"]
    //         );
    //     }

    //     session_destroy();
    //     header("Location: index.php?");
    //     exit;
    // }

    // function controller(){
    //     session_start();

    //     $email = $_POST['email'];

    //     $query = "SELECT email FROM mahasiswa WHERE email = '$email'";
    //     $cek = $this->db->getAllPrestasi($query);
    //     $data = mysqli_fetch_assoc($cek);

    //     // Cek jika user login berhasil
    //     if ($data) {
    //         // Cek level user
    //         if ($data['email'] = "mahasiswa.pcr.ac.id") {
    //             $_SESSION['email'] = $email;             
    //             header("location: index.php?page=indexMahasiswa");
    //             exit();
    //         } else if ($data['email'] == "pcr.ac.id") {
    //             $_SESSION['email'] = $email;
    //             header("location: index.php?page=berandaAdmin");
    //             exit();
    //         }
    //     }

    //     // Jika login gagal, arahkan kembali ke halaman login
    //     $_SESSION['login_success'] = false;
    //     header("location: index.php?");
    //     exit();
    // }

    function register()
    {
        $this->db->query("INSERT INTO mahasiswa (id_mahasiswa, nim, nama_lengkap, email, md5(password), ) VALUES() ");
    }

    function registrasi()
    {
        // var_dump($_POST);
        require_once '../app/libraries/email.php';

        $email = $_POST['email'];
        $nama = $_POST['nama'];
        $nim = $_POST['nim'];
        $prodi = $_POST['prodi'];
        $kelas = $_POST['kelas'];
        $angkatan = $_POST['angkatan'];
        $password = $_POST['password'];
        $password = password_hash($password, PASSWORD_DEFAULT);
        $code = md5($email . date('Y-m-d'));

        if(strpos($email, '@gmail.com')){
            header('Location : ' . BASEURL . '/login/registrasi');
        }
        $emailSender = new Email();
        $to = $email;
        $subject = 'Verification Account - Sistem Prestasi';
        $message = 'Hi, ' . $nama . '<br>Kamu mau input prestasi ya, verifikasi dulu sini <br> http://localhost/sistemPrestasi/public/Login/confirmEmail/' . $code;
        $fromEmail = 'no-reply@sistemprestasi.com';
        $fromName = 'Sistem Prestasi';

        $this->db->query("SELECT * FROM mahasiswa WHERE email = :email");
        $this->db->bind('email', $email);
        $result = $this->db->single();

        if ($result) {
            Flasher::setFlash('Email sudah ', 'Terdaftar', 'success');
            header('Location: ' . BASEURL . '/login/registrasi');
            exit;
        } else {
            $emailSender->send($to, $subject, $message, $fromEmail, $fromName);
            $insertQuery = "INSERT INTO mahasiswa (id_mahasiswa, nim, nama_lengkap, email, password, prodi, angkatan, kelas, verify_code) VALUES ('', :nim, :nama, :email, :password, :prodi, :angkatan, :kelas, :code)";
            $this->db->query($insertQuery);
            $this->db->bind('nim', $nim);
            $this->db->bind('nama', $nama);
            $this->db->bind('email', $email);
            $this->db->bind('password', $password);
            $this->db->bind('prodi', $prodi);
            $this->db->bind('angkatan', $angkatan);
            $this->db->bind('kelas', $kelas);
            $this->db->bind('code', $code);

            $this->db->execute();

            Flasher::setFlash('Data Berhasil', 'ditambahkan', 'success');
            header('Location: ' . BASEURL . '/login');
        }
    }

    function registrasiDosen()
    {
        // var_dump($_POST);
        require_once '../app/libraries/email.php';

        $email = $_POST['email'];
        $nama = $_POST['nama'];
        $nip = $_POST['nip'];
        $password = $_POST['password'];
        $password = password_hash($password, PASSWORD_DEFAULT);
        $code = md5($email . date('Y-m-d'));

        $emailSender = new Email();
        $to = $email;
        $subject = 'Verification Account - Sistem Prestasi';
        $message = 'Hi, ' . $nama . '<br>Kamu mau input prestasi ya, verifikasi dulu sini <br> http://localhost/sistemPrestasi/public/Login/confirmEmail/' . $code;
        $fromEmail = 'no-reply@sistemprestasi.com';
        $fromName = 'Sistem Prestasi';

        // Assuming you have a PDO instance in $this->db
        $query = "SELECT * FROM dosen WHERE email = :email";
        $this->db->query($query);
        $this->db->bind(':email', $email);
        $result = $this->db->single();

        if ($result) {
            Flasher::setFlash('Email sudah ', 'Terdaftar', 'success');
            header('Location: ' . BASEURL . '/login/regisDosen');
            exit;
        } else {
            $emailSender->send($to, $subject, $message, $fromEmail, $fromName);

            // Insert the data into the database
            $insertQuery = "INSERT INTO dosen (nip, nama_lengkap, email, password, level) VALUES (:nip, :nama, :email, :password, '')";
            $this->db->query($insertQuery);
            $this->db->bind(':nip', $nip);
            $this->db->bind(':nama', $nama);
            $this->db->bind(':email', $email);
            $this->db->bind(':password', $password);
            $this->db->single();

            Flasher::setFlash('Data Berhasil', 'ditambahkan', 'success');
            header('Location: ' . BASEURL . '/login');
        }
    }


    public function login()
        {
            if (isset($_POST['login'])) {                
                $email = $_POST['email'];
                $password = $_POST['password'];

                if (strpos($email, '@mahasiswa.pcr.ac.id')) {
                    $query = "SELECT id_mahasiswa, email, password FROM mahasiswa WHERE email = :email";
                } elseif (strpos($email, '@pcr.ac.id')) {
                    $query = "SELECT id_dosen, email, password, level FROM dosen WHERE email = :email";
                } else {
                    Flasher::setFlash("", "Akun ini bukan akun resmi organisasi", "danger");
                    header('Location: ' . BASEURL . '/Login');
                    exit;
                }

                $this->db->query($query);
                $this->db->bind(':email', $email);
                $result = $this->db->single();

                if ($result) {
                    // Verify the password using password_verify() function
                    if (password_verify($password, $result['password'])) {
                        if (strpos($email, '@mahasiswa.pcr.ac.id') !== false) {
                            $user_info['role'] = 'mahasiswa';
                            $_SESSION['id'] = $result['id_mahasiswa'];
                        } elseif (strpos($email, '@pcr.ac.id') !== false) {
                            $_SESSION['id_dosen'] = $result['id_dosen'];
                            $_SESSION['email'] = $result['email'];

                            if ($result['level'] === 'kaprodi') {
                                $user_info['role'] = 'kaprodi';
                                $_SESSION['id_kaprodi'] = $result['id_dosen'];
                            } else {
                                $user_info['role'] = 'admin';
                            }
                        }

                        // Redirect based on user role
                        if ($user_info['role'] === 'mahasiswa') {
                            // Redirect to mahasiswa dashboard
                            header('Location: ' . BASEURL . '/Prestasi');
                        } elseif ($user_info['role'] === 'admin') {
                            // Redirect to admin dashboard
                            header('Location: ' . BASEURL . '/Admin');
                        } elseif ($user_info['role'] === 'kaprodi') {
                            // Redirect to kaprodi dashboard
                            header('Location: ' . BASEURL . '/Kaprodi');
                        }
                        exit;
                    } else {
                        // Incorrect password
                        Flasher::setFlash("", "Email atau Password Salah!", "danger");
                        header('Location: ' . BASEURL . '/Login');
                        exit;
                    }
                } else {
                    // User not found
                    Flasher::setFlash("", "Email atau Password Salah!", "danger");
                    header('Location: ' . BASEURL . '/Login/index');
                    exit;
                }
            }
        }

    function confirmEmail($code)
    {
        if (isset($code)) {

            $this->db->query("SELECT * FROM mahasiswa WHERE verify_code = '$code'");
            $queryResult = $this->db->execute();

            if ($queryResult && $this->db->rowCount() > 0) {
                $user = $this->db->single();
                $id = $user['id_mahasiswa'];

                $this->db->query("UPDATE mahasiswa SET verify_status = 1 WHERE id_mahasiswa = :id");
                $this->db->bind('id', $id);

                if ($this->db->execute()) {
                    Flasher::setFlash('Pesan! ', 'Verifikasi Berhasil ', 'success');
                    header('Location: ' . BASEURL . '/login');
                    exit;
                } else {
                    Flasher::setFlash('Pesan! ', 'Verifikasi Gagal ', 'danger');
                    header('Location: ' . BASEURL . '/login/registrasi');
                    exit;
                }
            }
        }

        header('Location: ' . BASEURL . '/login/registrasi');
        exit;
    }
}
