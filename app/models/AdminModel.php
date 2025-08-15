<?php

class AdminModel
{
    private $db;
    private $dosen = "dosen";
    private $prestasi = "prestasi";

    function __construct()
    {
        $this->db = new database();
    }


    function getNamaDosen()
    {
        $this->db->query("SELECT nama_lengkap FROM " . $this->dosen . " WHERE id_dosen = ".$_SESSION['id_dosen']);
        return $this->db->single();
    }

    function dataDosen(){
        $this->db->query("SELECT * FROM dosen WHERE id_dosen = ".$_SESSION['id_dosen']);
        return $this->db->single();
    }

    function getCountPrestasi()
    {
        $this->db->query("SELECT COUNT(id_prestasi) FROM " . $this->prestasi . " WHERE status='Diterima' ");
        return $this->db->single();
    }

    function getInternational()
    {
        $this->db->query("SELECT COUNT(id_prestasi) FROM " . $this->prestasi . " WHERE tingkat='Internasional' AND status='Diterima' ");
        return $this->db->single();
    }

    function getNasional()
    {
        $this->db->query("SELECT COUNT(id_prestasi) FROM " . $this->prestasi . " WHERE tingkat='Nasional' AND status='Diterima' ");
        return $this->db->single();
    }

    function getLocal()
    {
        $this->db->query("SELECT COUNT(id_prestasi) FROM " . $this->prestasi . " WHERE tingkat='Lokal' AND status='Diterima' ");
        return $this->db->single();
    }

    function getAkademik()
    {
        $this->db->query("SELECT COUNT(id_prestasi) FROM " . $this->prestasi . " WHERE kategori='Akademik' AND status='Diterima' ");
        return $this->db->single();
    }

    function getNonAkademik()
    {
        $this->db->query("SELECT COUNT(id_prestasi) FROM " . $this->prestasi . " WHERE kategori='Non-akademik' AND status='Diterima' ");
        return $this->db->single();
    }

    function tahun1()
    {
        $this->db->query('SELECT COUNT(id_prestasi) FROM ' . $this->prestasi . ' WHERE YEAR(tanggal)=2023  AND status="Diterima" ');
        return $this->db->single();
    }

    function tahun2()
    {
        $this->db->query('SELECT COUNT(id_prestasi) FROM ' . $this->prestasi . ' WHERE YEAR(tanggal)=2024 AND status="Diterima" ');
        return $this->db->single();
    }

    function tahun3()
    {
        $this->db->query('SELECT COUNT(id_prestasi) FROM ' . $this->prestasi . ' WHERE YEAR(tanggal)=2025 AND status="Diterima" ');
        return $this->db->single();
    }

    function tahun4()
    {
        $this->db->query('SELECT COUNT(id_prestasi) FROM ' . $this->prestasi . ' WHERE YEAR(tanggal)=2026 AND status="Diterima" ');
        return $this->db->single();
    }

    function tahun5()
    {
        $this->db->query('SELECT COUNT(id_prestasi) FROM ' . $this->prestasi . ' WHERE YEAR(tanggal)=2027 AND status="Diterima" ');
        return $this->db->single();
    }

    function tahun6()
    {
        $this->db->query('SELECT COUNT(id_prestasi) FROM ' . $this->prestasi . ' WHERE YEAR(tanggal)=2028 AND status="Diterima" ');
        return $this->db->single();
    }

    function tahun7()
    {
        $this->db->query('SELECT COUNT(id_prestasi) FROM ' . $this->prestasi . ' WHERE YEAR(tanggal)=2029 AND status="Diterima" ');
        return $this->db->single();
    }

    function tahun8()
    {
        $this->db->query('SELECT COUNT(id_prestasi) FROM ' . $this->prestasi . ' WHERE YEAR(tanggal)=2030 AND status="Diterima" ');
        return $this->db->single();
    }

    
}
