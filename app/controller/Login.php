<?php

class login extends Controller
{
    public function index()
    {
        $this->view('login/login');
    }

    public function loginDosen()
    {
        $this->view('login/loginDosen');
    }

    public function registrasi()
    {
        $this->view('login/register');
    }

    public function regisDosen()
    {
        $this->view('login/regisAdmin');
    }

    public function sendEmail()
    {
        $this->model('loginModel')->registrasi();
    }

    public function regis()
    {
        $this->model('loginModel')->registrasiDosen();
    }

    public function Login()
    {
        // var_dump($_POST);
        $this->model('loginModel')->login();


        // $email = $_POST['email'];
        // $password = $_POST['password'];

        // $query = $this->db->query("SELECT email,password FROM mahasiswa where email = '$email' AND password = '$password' ");
        // $id = $this->db->query("SELECT id_mahasiswa FROM mahasiswa WHERE email = '$email' AND password = '$password'");

        // if ($email == $query && $password == $query) {
        //     Flasher::setFlash('Pesan! ', 'Email Belum Terdaftar ', 'danger');
        // } else {
        //     $user = mysqli_fetch_assoc($this->query);
        //     if (password_verify($password, $user['password'])) {
        //         if ($user['verif_status'] == 1) {
        //             session_start();
        //             $_SESSION['isLogin'] = true;
        //             $_SESSION['id'] = $id;
        //             $_SESSION['user'] = $user;

        //             header("location: " . BASEURL . "/Prestasi");
        //         } else {
        //             Flasher::setFlash('Pesan! ', 'Verifikasi Email Terlebih Dahulu ', 'danger');
        //         }
        //     } else {
        //         Flasher::setFlash('Pesan! ', 'Password Salah ', 'danger');
        //     }
        // }
    }

    function confirmEmail($code)
    {
        $this->model('loginModel')->confirmEmail($code);
    }
}
