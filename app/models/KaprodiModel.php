<?php

class KaprodiModel
{
    private $db;
    private $dosen = "dosen";

    function __construct()
    {
        $this->db = new database();
    }


    function getNama()
    {
        $this->db->query("SELECT nama_lengkap FROM " . $this->dosen . " WHERE id_dosen = ".$_SESSION['id_kaprodi']);
        return $this->db->single();
    }

    function dataKaprodi(){
        $this->db->query("SELECT * FROM dosen WHERE id_dosen = ".$_SESSION['id_kaprodi']);
        return $this->db->single();
    }

    function getCount()
    {
        $this->db->query("SELECT COUNT(id_prestasi) FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND prodi='Teknik Informatika' AND status='Diterima'");
        return $this->db->single();
    }

    function getData()
    {
        $this->db->query("SELECT * FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND prodi='Teknik Informatika' AND status='Diterima' OR status='Ditolak' ORDER BY prestasi.id_prestasi ");
        return $this->db->resultSet();
    }

    function getDataVerifikasi()
    {
        $this->db->query("SELECT * FROM prestasi, mahasiswa WHERE mahasiswa.id_mahasiswa=prestasi.id_mahasiswa AND prodi='Teknik Informatika' AND status='Diterima' ORDER BY prestasi.id_prestasi DESC ");        
        return $this->db->resultSet();
    }

    function data($id)
    {
        $this->db->query("SELECT * FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND id_prestasi=$id AND prodi='Teknik Informatika'");
        return $this->db->single();
    }

    function dataVerifikasi($id)
    {
        $this->db->query("SELECT * FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND id_prestasi=$id AND prodi='Teknik Informatika' AND prestasi.status='Diproses' ORDER BY prestasi.id_prestasi DESC  ");
        return $this->db->single();
    }

    function getAkademik()
    {
        $this->db->query("SELECT COUNT(id_prestasi) FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND prodi='Teknik Informatika' AND kategori='akademik' AND status='Diterima' ");
        return $this->db->single();
    }

    function getNonAkademik()
    {
        $this->db->query("SELECT COUNT(id_prestasi) FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND prodi='Teknik Informatika' AND kategori='non-akademik' AND status='Diterima' ");
        return $this->db->single();
    }

    function getInternational()
    {
        $this->db->query("SELECT COUNT(id_prestasi) FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND prodi='Teknik Informatika' AND tingkat='Internasional' AND status='Diterima' ");
        return $this->db->single();
    }

    function getNasional()
    {
        $this->db->query("SELECT COUNT(id_prestasi) FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND prodi='Teknik Informatika' AND tingkat='Nasional' AND status='Diterima' ");
        return $this->db->single();
    }

    function getLocal()
    {
        $this->db->query("SELECT COUNT(id_prestasi) FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND prodi='Teknik Informatika' AND tingkat='Lokal' AND status='Diterima' ");
        return $this->db->single();
    }

    function tahun1()
    {
        $this->db->query('SELECT COUNT(id_prestasi) FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND YEAR(tanggal)=2023 AND prodi="Teknik Informatika" AND status="Diterima" ');
        return $this->db->single();
    }

    function tahun2()
    {
        $this->db->query('SELECT COUNT(id_prestasi) FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND YEAR(tanggal)=2024 AND prodi="Teknik Informatika" AND status="Diterima" ');
        return $this->db->single();
    }

    function tahun3()
    {
        $this->db->query('SELECT COUNT(id_prestasi) FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND YEAR(tanggal)=2025 AND prodi="Teknik Informatika" AND status="Diterima" ');
        return $this->db->single();
    }

    function tahun4()
    {
        $this->db->query('SELECT COUNT(id_prestasi) FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND YEAR(tanggal)=2026 AND prodi="Teknik Informatika" AND  status="Diterima" ');
        return $this->db->single();
    }

    function tahun5()
    {
        $this->db->query('SELECT COUNT(id_prestasi) FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND YEAR(tanggal)=2027 AND prodi="Teknik Informatika" AND  status="Diterima" ');
        return $this->db->single();
    }

    function tahun6()
    {
        $this->db->query('SELECT COUNT(id_prestasi) FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND YEAR(tanggal)=2028 AND prodi="Teknik Informatika" AND status="Diterima" ');
        return $this->db->single();
    }

    function tahun7()
    {
        $this->db->query('SELECT COUNT(id_prestasi) FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND YEAR(tanggal)=2029 AND prodi="Teknik Informatika" AND status="Diterima" ');
        return $this->db->single();
    }

    function tahun8()
    {
        $this->db->query('SELECT COUNT(id_prestasi) FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND YEAR(tanggal)=2030 AND prodi="Teknik Informatika" AND status="Diterima" ');
        return $this->db->single();
    }

    function terima($id)
    {
        $verify = $this->db->query("SELECT verifyK FROM prestasi WHERE id_prestasi=$id");

        $total = 0;
        $verify = PDO::PARAM_INT;
        $total += $verify;

        $this->db->query("UPDATE prestasi SET verifyK=$total WHERE id_prestasi=$id");
        return $this->db->single();
    }

    function tolak($id)
    {
        $verify = $this->db->query("SELECT verifyK FROM prestasi WHERE id_prestasi=$id");

        $total = 2;
        $verify = PDO::PARAM_INT;
        $total += $verify;

        $this->db->query("UPDATE prestasi SET verifyK=$total WHERE id_prestasi=$id");
        return $this->db->single();
    }
}
