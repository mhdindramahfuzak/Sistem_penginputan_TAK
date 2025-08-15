<?php

class Prestasi extends Controller
{

    public function index()
    {
        $data['nama'] = $this->model('PrestasiModel')->getNama();
        // $data['picture'] = $this->model('PrestasiModel')->getGambar();

        $data['judul'] = "Beranda";

        $this->view('parts/user/header', $data);
        $this->view('user/beranda', $data);
        $this->view('parts/user/footer');
    }

    public function TambahData()
    {
        $data['nama'] = $this->model('PrestasiModel')->getNama();
        $data['data'] = $this->model('PrestasiModel')->dataMhs();

        $data['judul'] = "Masukkan Data";

        $this->view('parts/user/header', $data);
        $this->view('user/inputprestasi', $data);
        $this->view('parts/user/footer');
    }

    public function TambahDataKelompok()
    {
        // Retrieve the nim data from the form
        $nimArray = array(); // Initialize an empty array to store the values

        // Assuming $_POST['nim1'], $_POST['nim2'], and $_POST['nim3'] are the inputs from the form
        // The foreach loop will loop through each input value and add it to the $nimArray
        foreach ($_POST as $key => $value) {
            if (strpos($key, 'nim') === 0) {
                $nimArray[] = $value;
            }
        }

        // Prepare the data to be passed to the view
        $data['nimArray'] = $nimArray;
        $data['nama'] = $this->model('PrestasiModel')->getNama();
        $data['data'] = $this->model('PrestasiModel')->dataMhs();

        $data['judul'] = "Masukkan Data";

        // Load the view and pass the data
        $this->view('parts/user/header', $data);
        $this->view('user/inputprestasikel', $data);
        $this->view('parts/user/footer');
    }


    public function History()
    {
        $data['nama'] = $this->model('PrestasiModel')->getNama();
        $data['data'] = $this->model('PrestasiModel')->getHistory();

        $data['judul'] = "Riwayat";

        $this->view('parts/user/header', $data);
        $this->view('user/history', $data);
        $this->view('parts/user/footer');
    }

    public function profile()
    {
        $data['nama'] = $this->model('PrestasiModel')->getNama();
        $data['data'] = $this->model('PrestasiModel')->dataMhs();

        $data['judul'] = "Profile";

        $this->view('parts/user/header', $data);
        $this->view('user/profile', $data);
        $this->view('parts/user/footer');
    }

    public function kelompok()
    {
        // $data['data'] = $_POST['data'];
        $data['nama'] = $this->model('PrestasiModel')->getNama();

        $data['judul'] = "Masukkan Data Kelompok";

        $this->view('parts/user/header', $data);
        $this->view('user/jmlhkel', $data);
        $this->view('parts/user/header');
    }

    public function insertData()
    {        
        $this->model('PrestasiModel')->insertData($_POST, $_FILES);        

        header('Location: ' . BASEURL . '/Prestasi/History');
        exit;
    }

    public function insertDataK()
    {
        $this->model('PrestasiModel')->insertDataK($_POST, $_FILES);
        header('Location: ' . BASEURL . '/Prestasi/History');
    }

    public function getubah()
    {
        echo json_encode($this->model('PrestasiModel')->ubah($_POST['id']));
    }

    public function ubah()
    {
        $this->model('PrestasiModel')->editData($_POST, $_FILES);
    }

    public function detail($id)
    {
        $data['nama'] = $this->model('PrestasiModel')->getNama();
        $data['data'] = $this->model('PrestasiModel')->getDetail($id);

        $data['judul'] = "Detail";

        $this->view('parts/user/header', $data);
        $this->view('user/detail', $data);
        $this->view('parts/user/footer');
    }

    public function pdf($id)
    {

        $data['data'] = $this->model('PrestasiModel')->pdf($id);
        require_once '../app/views/user/pdf.php';
        // Membuat objek PDF
        $pdf = new PDF();

        // Cetak data ke dalam PDF
        $pdf->cetakData($data);

        // Output PDF
        $pdf->Output();
    }

    public function logout()
    {
        $this->model('PrestasiModel')->logout();

        // Redirect to the logout view
        header("Location: " . BASEURL . "/Login");
        exit;
    }
}
