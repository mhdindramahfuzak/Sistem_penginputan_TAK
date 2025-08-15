<?php

class Kaprodi extends Controller
{
    public function index()
    {
        $data['nama'] = $this->model('KaprodiModel')->getNama();
        $data['prestasi'] = $this->model('KaprodiModel')->getCount();
        $data['akademik'] = $this->model('KaprodiModel')->getAkademik();
        $data['non-akademik'] = $this->model('KaprodiModel')->getNonAkademik();
        $data['international'] = $this->model('KaprodiModel')->getInternational();
        $data['nasional'] = $this->model('KaprodiModel')->getNasional();
        $data['local'] = $this->model('KaprodiModel')->getLocal();

        $data['tahun1'] = $this->model('KaprodiModel')->tahun1();
        $data['tahun2'] = $this->model('KaprodiModel')->tahun2();
        $data['tahun3'] = $this->model('KaprodiModel')->tahun3();
        $data['tahun4'] = $this->model('KaprodiModel')->tahun4();
        $data['tahun5'] = $this->model('KaprodiModel')->tahun5();
        $data['tahun6'] = $this->model('KaprodiModel')->tahun6();
        $data['tahun7'] = $this->model('KaprodiModel')->tahun7();
        $data['tahun8'] = $this->model('KaprodiModel')->tahun8();

        $data['judul'] = "Beranda";

        $this->view('parts/kaprodi/header', $data);
        $this->view('kaprodi/index', $data);
        $this->view('parts/kaprodi/footer', $data);
    }

    public function Riwayat()
    {
        $data['nama'] = $this->model('KaprodiModel')->getNama();
        $data['data'] = $this->model('KaprodiModel')->getData();

        $data['judul'] = "Riwayat Prestasi";

        $this->view('parts/kaprodi/header', $data);
        $this->view('kaprodi/data-prestasi', $data);
        $this->view('parts/kaprodi/footer');
    }

    public function Verifikasi()
    {
        $data['nama'] = $this->model('KaprodiModel')->getNama();
        $data['data'] = $this->model('PrestasiModel')->verif();

        $data['judul'] = "Verifikasi Data";

        $this->view('parts/kaprodi/header', $data);
        $this->view('kaprodi/verifikasi', $data);
        $this->view('parts/kaprodi/footer');
    }

    public function detail($id)
    {
        $data['nama'] = $this->model('KaprodiModel')->getNama();
        $data['data'] = $this->model('KaprodiModel')->data($id);
        
        $data['judul'] = "Detail Data Prestasi";
        $this->view('parts/kaprodi/header', $data);
        $this->view('kaprodi/detail', $data);
        $this->view('parts/kaprodi/footer');
    }

    public function detailVerifikasi($id)
    {
        $data['data'] = $this->model('KaprodiModel')->dataVerifikasi($id);

        $data['judul'] = "Detail Data Prestasi";
        
        $this->view('parts/kaprodi/header', $data);
        $this->view('kaprodi/detailVerifikasi', $data);
        $this->view('parts/kaprodi/footer');
    }

    public function CetakPDF()
    {
        $data['data'] = $this->model('PrestasiModel')->getData();

        $this->view('Kaprodi/pdf', $data);
    }

    public function excel()
    {
        $data['data'] = $this->model('KaprodiModel')->getData();

        $this->view('kaprodi/excel', $data);
    }

    public function profile()
    {
        $data['nama'] = $this->model('AdminModel')->getNamaDosen();
        $data['data'] = $this->model('KaprodiModel')->dataKaprodi();

        $data['judul'] = "Profile";

        $this->view('parts/kaprodi/header', $data);
        $this->view('admin/profileAdmin', $data);
        $this->view('parts/kaprodi/footer');
    }

    public function terima($id)
    {
        if ($this->model('KaprodiModel')->terima($id)) {            
            header('Location: ' . BASEURL . '/Kaprodi/Verifikasi');
            exit;
        } else {            
            header('Location: ' . BASEURL . '/Kaprodi/Verifikasi');
            exit;
            
        }
    }

    public function tolak($id){
        if ($this->model('KaprodiModel')->tolak($id)) {            
            header('Location: ' . BASEURL . '/Kaprodi/Verifikasi');
            exit;
        } else {            
            header('Location: ' . BASEURL . '/Kaprodi/Verifikasi');
            exit;            
        }
    }
}
