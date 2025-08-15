<?php

class Admin extends Controller
{

    public function index()
    {
        $data['nama'] = $this->model('AdminModel')->getNamaDosen();
        $data['prestasi'] = $this->model('AdminModel')->getCountPrestasi();
        $data['akademik'] = $this->model('AdminModel')->getAkademik();
        $data['non-akademik'] = $this->model('AdminModel')->getNonAkademik();

        $data['tahun1'] = $this->model('AdminModel')->tahun1();
        $data['tahun2'] = $this->model('AdminModel')->tahun2();
        $data['tahun3'] = $this->model('AdminModel')->tahun3();
        $data['tahun4'] = $this->model('AdminModel')->tahun4();
        $data['tahun5'] = $this->model('AdminModel')->tahun5();
        $data['tahun6'] = $this->model('AdminModel')->tahun6();
        $data['tahun7'] = $this->model('AdminModel')->tahun7();
        $data['tahun8'] = $this->model('AdminModel')->tahun8();

        $data['international'] = $this->model('AdminModel')->getInternational();
        $data['nasional'] = $this->model('AdminModel')->getNasional();
        $data['local'] = $this->model('AdminModel')->getLocal();

        $data['judul'] = "Beranda";

        $this->view('parts/admin/headerAdmin', $data);
        $this->view('admin/dashboard', $data);
        $this->view('parts/admin/footerAdmin', $data);
    }

    public function Riwayat()
    {
        $data['nama'] = $this->model('AdminModel')->getNamaDosen();
        $data['data'] = $this->model('PrestasiModel')->getData();

        $data['judul'] = "Riwayat Prestasi";

        $this->view('parts/admin/headerAdmin', $data);
        $this->view('admin/data-prestasi', $data);
        $this->view('parts/admin/footerAdmin');
    }

    public function Verifikasi()
    {
        $data['nama'] = $this->model('AdminModel')->getNamaDosen();
        $data['data'] = $this->model('PrestasiModel')->getDataVerifikasi();

        $data['judul'] = "Verifikasi Data";

        $this->view('parts/admin/headerAdmin', $data);
        $this->view('admin/verifikasi-data', $data);
        $this->view('parts/admin/footerAdmin');
    }

    public function detail($id)
    {
        $data['nama'] = $this->model('AdminModel')->getNamaDosen();
        $data['data'] = $this->model('PrestasiModel')->data($id);

        $data['judul'] = "Detail Data Prestasi";
        $this->view('parts/admin/headerAdmin', $data);
        $this->view('admin/detailPrestasi', $data);
        $this->view('parts/admin/footerAdmin');
    }

    public function detailVerifikasi($id)
    {
        $data['nama'] = $this->model('AdminModel')->getNamaDosen();
        $data['data'] = $this->model('PrestasiModel')->dataVerifikasi($id);

        $data['judul'] = "Detail Data Prestasi";
        $this->view('parts/admin/headerAdmin', $data);
        $this->view('admin/detailVerifikasi', $data);
        $this->view('parts/admin/footerAdmin');
    }

    public function profile()
    {
        $data['nama'] = $this->model('AdminModel')->getNamaDosen();
        $data['data'] = $this->model('AdminModel')->dataDosen();

        $data['judul'] = "Profile";

        $this->view('parts/admin/headerAdmin', $data);
        $this->view('kaprodi/profile', $data);
        $this->view('parts/admin/footerAdmin');
    }

    public function CetakPDF()
    {
        $data['data'] = $this->model('PrestasiModel')->getData();

        $this->view('admin/Cetak PDF', $data);
    }

    public function excel()
    {
        $data['data'] = $this->model('PrestasiModel')->getData();

        $this->view('admin/excel', $data);
    }

    public function terima($id)
    {
        if ($this->model('PrestasiModel')->terima($id)) {            
            header('Location: ' . BASEURL . '/Admin/Verifikasi');
            exit;
        } else {            
            header('Location: ' . BASEURL . '/Admin/Verifikasi');
            exit;
        }
    }

    public function tolak($id)
    {
        if ($this->model('PrestasiModel')->tolak($id)) {            
            header('Location: ' . BASEURL . '/Admin/Verifikasi');
            exit;
        } else {            
            header('Location: ' . BASEURL . '/Admin/Verifikasi');
            exit;
        }
    }

    public function logout()
    {
        $this->model('PrestasiModel')->logout();

        // Redirect to the logout view
        header("Location: " . BASEURL . "/Login");
        exit;
    }
}
