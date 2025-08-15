<?php

class PrestasiModel
{
    private $db;
    private $prestasi = "prestasi";
    private $mahasiswa = "mahasiswa";

    function __construct()
    {
        $this->db = new Database;
    }

    //mahasiswa
    function getAllDataPrestasi()
    {
        $this->db->query("SELECT * FROM" . $this->prestasi);
        return $this->db->resultSet();
    }

    function getHistory()
    {
        $query = "SELECT * FROM " . $this->prestasi . ", " . $this->mahasiswa . " WHERE prestasi.id_mahasiswa = mahasiswa.id_mahasiswa AND mahasiswa.id_mahasiswa = :id ORDER BY prestasi.id_prestasi DESC";
        $this->db->query($query);
        $this->db->bind(':id', $_SESSION['id']);
        return $this->db->resultSet();
    }

    function ubah($id)
    {
        $this->db->query("SELECT * FROM " . $this->mahasiswa . " WHERE id_mahasiswa = " . $id);
        return $this->db->single();
    }

    function insertData($data, $files)
    {
        require_once '../app/libraries/email.php';
        $emailSender = new Email();
        $to = ['said22ti@mahasiswa.pcr.ac.id', 'pinus22ti@mahasiswa.pcr.ac.id'];
        $subject = 'Verification Account - Sistem Prestasi';
        $message = 'Hi Kemahasiswaan dan Kaprodi Teknik Informatika, <br>Mahasiswa Membuat Pengajuan Prestasi Baru.';
        $fromEmail = 'no-reply@sistemprestasi.com';
        $fromName = 'Sistem Prestasi';

        $prestasiQuery = "INSERT INTO prestasi (id_prestasi, id_mahasiswa, nama_prestasi, penyelenggara, tingkat, juara, tempat, tanggal, kategori, sertifikat, dokumentasi, status, verifyA, verifyK, published_at) VALUES (
        '', :id_mahasiswa, :nama_prestasi, :penyelenggara, :tingkat, :juara, :tempat, :tanggal, :kategori, :sertifikat, :dokumentasi, :status, :verifyA, :verifyK, :published_at)";

        $this->db->query($prestasiQuery);
        $this->db->bind(':id_mahasiswa', $data['id_mahasiswa']);
        $this->db->bind(':nama_prestasi', $data['nama_prestasi']);
        $this->db->bind(':penyelenggara', $data['nim']);
        $this->db->bind(':tingkat', $data['tingkat']);
        $this->db->bind(':juara', $data['juara']);
        $this->db->bind(':tempat', $data['tempat']);
        $this->db->bind(':tanggal', $data['tanggal']);
        $this->db->bind(':kategori', $data['kategori']);

        // Proses Upload File Sertifikat
        if (isset($files['sertifikat']) && $files['sertifikat']['error'] === UPLOAD_ERR_OK) {
            $sertifikatFile = $files['sertifikat'];
            $sertifikatPath = 'picture/sertifikat/';
            $sertifikatName = $sertifikatFile['name'];
            $sertifikatTempPath = $sertifikatFile['tmp_name'];
            $sertifikatDestination = $sertifikatPath . $sertifikatName;


            // Check if the file has a valid extension (adjust the allowed extensions as needed)
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
            $dokumentasiExtension = strtolower(pathinfo($sertifikatName, PATHINFO_EXTENSION));
            if (!in_array($dokumentasiExtension, $allowedExtensions)) {
                echo 'Invalid dokumentasi file extension. Allowed extensions: ' . implode(', ', $allowedExtensions);
                return false;
            }

            // Optionally, you can also check the file size to prevent large uploads if needed
            $maxFileSize = 5 * 1024 * 1024; // 5 MB (adjust the size as needed)
            if ($sertifikatFile['size'] > $maxFileSize) {
                echo 'Dokumentasi file size exceeds the limit of ' . $maxFileSize / (1024 * 1024) . ' MB.';
                return false;
            }

            if (move_uploaded_file($sertifikatTempPath, $sertifikatDestination)) {
                $this->db->bind(':sertifikat', $sertifikatDestination);
            } else {
                echo 'Failed to upload sertifikat file.';
                return false;
            }
        } else {
            echo 'No sertifikat file uploaded.';
            return false;
        }

        // Proses Upload File Dokumentasi
        if (isset($files['dokumentasi']) && $files['dokumentasi']['error'] === UPLOAD_ERR_OK) {
            $dokumentasiFile = $files['dokumentasi'];
            $dokumentasiPath = 'picture/dokumentasi/';
            $dokumentasiName = $dokumentasiFile['name'];
            $dokumentasiTempPath = $dokumentasiFile['tmp_name'];
            $dokumentasiDestination = $dokumentasiPath . $dokumentasiName;

            // Check if the file has a valid extension (adjust the allowed extensions as needed)
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
            $dokumentasiExtension = strtolower(pathinfo($dokumentasiName, PATHINFO_EXTENSION));
            if (!in_array($dokumentasiExtension, $allowedExtensions)) {
                echo 'Invalid dokumentasi file extension. Allowed extensions: ' . implode(', ', $allowedExtensions);
                return false;
            }

            // Optionally, you can also check the file size to prevent large uploads if needed
            $maxFileSize = 5 * 1024 * 1024; // 5 MB (adjust the size as needed)
            if ($dokumentasiFile['size'] > $maxFileSize) {
                echo 'Dokumentasi file size exceeds the limit of ' . $maxFileSize / (1024 * 1024) . ' MB.';
                return false;
            }

            if (move_uploaded_file($dokumentasiTempPath, $dokumentasiDestination)) {
                $this->db->bind(':dokumentasi', $dokumentasiDestination);
            } else {
                return false;
            }
        } else {
            return false;
        }

        $this->db->bind(':status', 'Diproses');
        $this->db->bind(':verifyA', 0);
        $this->db->bind(':verifyK', 0);
        $this->db->bind(':published_at', date('Y-m-d H:i:s'));

        if ($this->db->rowCount()) {
            $emailSender->send($to, $subject, $message, $fromEmail, $fromName);        
            header('Location: ' . BASEURL . '/Prestasi/TambahData');
            exit;
        } else {        
            header('Location: ' . BASEURL . '/Prestasi/TambahData');
            exit;
        }
    }

    function insertDataK($data, $files)
    {
        require_once '../app/libraries/email.php';
        $emailSender = new Email();
        $to = ['said22ti@mahasiswa.pcr.ac.id', 'pinus22ti@mahasiswa.pcr.ac.id'];
        $subject = 'Verification Account - Sistem Prestasi';
        $message = 'Hi Kemahasiswaan dan Kaprodi Teknik Informatika, <br>Mahasiswa Membuat Pengajuan Prestasi Berkelompok Baru.';
        $fromEmail = 'no-reply@sistemprestasi.com';
        $fromName = 'Sistem Prestasi';

        // // $i=1;
        // var_dump($data['nim'.$i]);
        // var_dump($data['nim1']);
        
        $nimArray = array();

        foreach ($data as $key => $value) {
            if (strpos($key, 'nim') === 0) {
                $nimArray[] = $value;
            }
        }

        $i=0;

        foreach ($nimArray as $nim) {
            $this->db->query("SELECT * FROM mahasiswa WHERE nim = :nim");
            $this->db->bind(':nim', $nim);

            $cek = $this->db->single();
            $id = $cek['id_mahasiswa'];

            $prestasiQuery = "INSERT INTO prestasi (id_prestasi, id_mahasiswa, nama_prestasi, penyelenggara, tingkat, juara, tempat, tanggal, kategori, sertifikat, dokumentasi, status, verifyA, verifyK) VALUES (
        '', :id_mahasiswa, :nama_prestasi, :penyelenggara, :tingkat, :juara, :tempat, :tanggal, :kategori, :sertifikat, :dokumentasi, :status, :verifyA, :verifyK)";

            $this->db->query($prestasiQuery);
            $this->db->bind(':id_mahasiswa', $id);
            $this->db->bind(':nama_prestasi', $data['nama_prestasi']);
            $this->db->bind(':penyelenggara', $data['penyelenggara']);
            $this->db->bind(':tingkat', $data['tingkat']);
            $this->db->bind(':juara', $data['juara']);
            $this->db->bind(':tempat', $data['tempat']);
            $this->db->bind(':tanggal', $data['tanggal']);
            $this->db->bind(':kategori', $data['kategori']);

            // Proses Upload File Sertifikat
            if (isset($files['sertifikat']) && is_uploaded_file($files['sertifikat']['tmp_name']) && $files['sertifikat']['error'] === UPLOAD_ERR_OK) {
                $sertifikatFile = $files['sertifikat'];
                $sertifikatPath = 'picture/sertifikat/';
                $sertifikatName = $sertifikatFile['name'];
                $sertifikatTempPath = $sertifikatFile['tmp_name'];
                $sertifikatDestination = $sertifikatPath . $sertifikatName;


                // Check if the file has a valid extension (adjust the allowed extensions as needed)
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
                $dokumentasiExtension = strtolower(pathinfo($sertifikatName, PATHINFO_EXTENSION));
                if (!in_array($dokumentasiExtension, $allowedExtensions)) {
                    echo 'Invalid dokumentasi file extension. Allowed extensions: ' . implode(', ', $allowedExtensions);
                    return false;
                }

                // Optionally, you can also check the file size to prevent large uploads if needed
                $maxFileSize = 5 * 1024 * 1024; // 5 MB (adjust the size as needed)
                if ($sertifikatFile['size'] > $maxFileSize) {
                    echo 'Dokumentasi file size exceeds the limit of ' . $maxFileSize / (1024 * 1024) . ' MB.';
                    return false;
                }

                if (copy($sertifikatTempPath, $sertifikatDestination)) {
                    $this->db->bind(':sertifikat', $sertifikatDestination);
                } else {
                    echo 'Failed to upload sertifikat file.';
                    return false;
                }
            } else {
                echo 'No sertifikat file uploaded.';
                return false;
            }

            // Proses Upload File Dokumentasi
            if (isset($files['dokumentasi']) && is_uploaded_file($files['dokumentasi']['tmp_name']) && $files['dokumentasi']['error'] === UPLOAD_ERR_OK) {
                $dokumentasiFile = $files['dokumentasi'];
                $dokumentasiPath = 'picture/dokumentasi/';
                $dokumentasiName = $dokumentasiFile['name'];
                $dokumentasiTempPath = $dokumentasiFile['tmp_name'];
                $dokumentasiDestination = $dokumentasiPath . $dokumentasiName;

                // Check if the file has a valid extension (adjust the allowed extensions as needed)
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
                $dokumentasiExtension = strtolower(pathinfo($dokumentasiName, PATHINFO_EXTENSION));
                if (!in_array($dokumentasiExtension, $allowedExtensions)) {
                    echo 'Invalid dokumentasi file extension. Allowed extensions: ' . implode(', ', $allowedExtensions);
                    return false;
                }

                // Optionally, you can also check the file size to prevent large uploads if needed
                $maxFileSize = 5 * 1024 * 1024; // 5 MB (adjust the size as needed)
                if ($dokumentasiFile['size'] > $maxFileSize) {
                    echo 'Dokumentasi file size exceeds the limit of ' . $maxFileSize / (1024 * 1024) . ' MB.';
                    return false;
                }

                if (copy($dokumentasiTempPath, $dokumentasiDestination)) {
                    $this->db->bind(':dokumentasi', $dokumentasiDestination);
                } else {
                    return false;
                }
            } else {

                return false;
            }

            $this->db->bind(':status', 'Diproses');
            $this->db->bind(':verifyA', 0);
            $this->db->bind(':verifyK', 0);

            if ($this->db->rowCount()) {
                $i++;
                if($i==count($nimArray)){
                    $emailSender->send($to, $subject, $message, $fromEmail, $fromName);
                exit;
                }
            } else {            
                header('Location: ' . BASEURL . '/Prestasi/TambahData');
                exit;
            }
        }
    }

    function editData($data, $files)
    {
        $prestasiQuery = "UPDATE prestasi (id_prestasi, id_mahasiswa, nama_prestasi, penyelenggara, tingkat, juara, tempat, tanggal, kategori, sertifikat, dokumentasi, status, verifyA, verifyK, published_at) SET 
        '', :id_mahasiswa, :nama_prestasi, :penyelenggara, :tingkat, :juara, :tempat, :tanggal, :kategori, :sertifikat, :dokumentasi, :status, :verifyA, :verifyK, :published_at WHERE id = :id";

        $this->db->query($prestasiQuery);
        $this->db->bind(':id_mahasiswa', $data['id_mahasiswa']);
        $this->db->bind(':nama_prestasi', $data['nama_prestasi']);
        $this->db->bind(':penyelenggara', $data['nim']);
        $this->db->bind(':tingkat', $data['tingkat']);
        $this->db->bind(':juara', $data['juara']);
        $this->db->bind(':tempat', $data['tempat']);
        $this->db->bind(':tanggal', $data['tanggal']);
        $this->db->bind(':kategori', $data['kategori']);

        // Proses Upload File Sertifikat
        if (isset($files['sertifikat']) && $files['sertifikat']['error'] === UPLOAD_ERR_OK) {
            $sertifikatFile = $files['sertifikat'];
            $sertifikatPath = 'picture/sertifikat/';
            $sertifikatName = $sertifikatFile['name'];
            $sertifikatTempPath = $sertifikatFile['tmp_name'];
            $sertifikatDestination = $sertifikatPath . $sertifikatName;


            // Check if the file has a valid extension (adjust the allowed extensions as needed)
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
            $dokumentasiExtension = strtolower(pathinfo($sertifikatName, PATHINFO_EXTENSION));
            if (!in_array($dokumentasiExtension, $allowedExtensions)) {
                echo 'Invalid dokumentasi file extension. Allowed extensions: ' . implode(', ', $allowedExtensions);
                return false;
            }

            // Optionally, you can also check the file size to prevent large uploads if needed
            $maxFileSize = 5 * 1024 * 1024; // 5 MB (adjust the size as needed)
            if ($sertifikatFile['size'] > $maxFileSize) {
                echo 'Dokumentasi file size exceeds the limit of ' . $maxFileSize / (1024 * 1024) . ' MB.';
                return false;
            }

            if (move_uploaded_file($sertifikatTempPath, $sertifikatDestination)) {
                $this->db->bind(':sertifikat', $sertifikatDestination);
            } else {
                echo 'Failed to upload sertifikat file.';
                return false;
            }
        } else {
            echo 'No sertifikat file uploaded.';
            return false;
        }

        // Proses Upload File Dokumentasi
        if (isset($files['dokumentasi']) && $files['dokumentasi']['error'] === UPLOAD_ERR_OK) {
            $dokumentasiFile = $files['dokumentasi'];
            $dokumentasiPath = 'picture/dokumentasi/';
            $dokumentasiName = $dokumentasiFile['name'];
            $dokumentasiTempPath = $dokumentasiFile['tmp_name'];
            $dokumentasiDestination = $dokumentasiPath . $dokumentasiName;

            // Check if the file has a valid extension (adjust the allowed extensions as needed)
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
            $dokumentasiExtension = strtolower(pathinfo($dokumentasiName, PATHINFO_EXTENSION));
            if (!in_array($dokumentasiExtension, $allowedExtensions)) {
                echo 'Invalid dokumentasi file extension. Allowed extensions: ' . implode(', ', $allowedExtensions);
                return false;
            }

            // Optionally, you can also check the file size to prevent large uploads if needed
            $maxFileSize = 5 * 1024 * 1024; // 5 MB (adjust the size as needed)
            if ($dokumentasiFile['size'] > $maxFileSize) {
                echo 'Dokumentasi file size exceeds the limit of ' . $maxFileSize / (1024 * 1024) . ' MB.';
                return false;
            }

            if (move_uploaded_file($dokumentasiTempPath, $dokumentasiDestination)) {
                $this->db->bind(':dokumentasi', $dokumentasiDestination);
            } else {
                return false;
            }
        } else {
            return false;
        }

        $this->db->bind(':status', 'Diproses');
        $this->db->bind(':verifyA', 0);
        $this->db->bind(':verifyK', 0);
        $this->db->bind(':published_at', date('Y-m-d H:i:s'));
        $this->db->bind(':id', $data['id']);

        if ($this->db->rowCount()) {        
            header('Location: ' . BASEURL . '/Prestasi/TambahData');
            exit;
        } else {        
            header('Location: ' . BASEURL . '/Prestasi/TambahData');
            exit;
        }
    }

    function dataMhs()
    {
        $this->db->query("SELECT * FROM " . $this->mahasiswa . " WHERE id_mahasiswa = " . $_SESSION['id']);
        return $this->db->single();
    }

    function getNama()
    {
        // if (!isset($_SESSION["id"])) {
        // // Handle the case where the "id" is not set in the session, maybe redirect to a login page.
        // return null;
        // }

        $this->db->query("SELECT * FROM " . $this->mahasiswa . " WHERE id_mahasiswa =" . $_SESSION["id"]);
        return $this->db->single();
    }

    function getData()
    {
        $this->db->query("SELECT * FROM " . $this->prestasi . "," . $this->mahasiswa . " WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND status='Diterima' ORDER BY id_prestasi DESC");
        return $this->db->resultSet();
    }

    function pdf($id)
    {
        $this->db->query("SELECT * FROM " . $this->prestasi . "," . $this->mahasiswa . " WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND status='Diterima' AND id_prestasi = " . $id);
        return $this->db->single();
    }

    function getDataVerifikasi()
    {
        $this->db->query("SELECT * FROM " . $this->prestasi . "," . $this->mahasiswa . " WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND status='Diproses' AND prestasi.verifyA=0 ORDER BY prestasi.id_prestasi DESC");
        return $this->db->resultSet();
    }

    function verif()
    {
        $this->db->query("SELECT * FROM " . $this->prestasi . "," . $this->mahasiswa . " WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND status='Diproses' AND prestasi.verifyK=0 AND mahasiswa.prodi='Teknik Informatika' ORDER BY prestasi.id_prestasi DESC");
        return $this->db->resultSet();
    }

    function data($id)
    {
        $this->db->query("SELECT * FROM " . $this->prestasi . "," . $this->mahasiswa . " WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND id_prestasi=$id");
        return $this->db->single();
    }

    function dataVerifikasi($id)
    {
        $this->db->query("SELECT * FROM " . $this->prestasi . "," . $this->mahasiswa . " WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND id_prestasi=$id AND status='Diproses' ");
        return $this->db->single();
    }

    function getdataVerif($id)
    {
        $this->db->query("SELECT * FROM " . $this->prestasi . "," . $this->mahasiswa . " WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND id_prestasi=$id AND status='Diproses' AND prodi='Teknik Informatika' ");
        return $this->db->single();
    }

    function getDetail($id)
    {
        $this->db->query("SELECT * FROM prestasi, mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND id_prestasi=$id");
        return $this->db->single();
    }

    function terima($id)
    {
        $verify = $this->db->query("SELECT verifyA FROM prestasi WHERE id_prestasi=$id");

        $total = 0;
        $verify = PDO::PARAM_INT;
        $total += $verify;

        $this->db->query("UPDATE prestasi SET verifyK=$total WHERE id_prestasi=$id");
        $this->db->single();

        $this->db->query("UPDATE prestasi SET verifyA=$total WHERE id_prestasi=$id");
        return $this->db->single();
    }

    function tolak($id)
    {
        $verify = $this->db->query("SELECT verifyA FROM prestasi WHERE id_prestasi=$id");

        $total = 2;
        $verify = PDO::PARAM_INT;
        $total += $verify;

        $this->db->query("UPDATE prestasi SET verifyA=$total WHERE id_prestasi=$id");
        return $this->db->single();
    }

    function autoUpdate()
    {
        $verifA = $this->db->query("SELECT verifyA FROM prestasi");
        $verifK = $this->db->query("SELECT verifyK FROM prestasi");

        if ($verifA == 1 && $verifK == 1) {
            $this->db->query("UPDATE prestasi SET status='Diterima' ");
            return $this->db->single();
        } else if ($verifA == 1 && $verifK == 0) {
            $this->db->query("UPDATE prestasi SET status='Diproses' ");
            return $this->db->single();
        } else if ($verifA >= 1 && $verifK >= 1) {
            $this->db->query("UPDATE prestasi SET status='Ditolak' ");
            return $this->db->single();
        }
    }

    function logout()
    {
        session_unset();
        session_destroy();
    }
}
