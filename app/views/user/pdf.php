<?php
require_once '../app/libraries/fpdf/fpdf.php';

// Mendefinisikan class PDF
class PDF extends FPDF
{
    // Fungsi untuk membuat header laporan
    function Header()
    {
        // Judul laporan
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, 'Laporan Pencatatan Prestasi', 0, 1, 'C');
        $this->Ln(10);
    }


    function cetakData($data)
    {
        $pdf = new FPDF();
        // Membuat halaman baru
        $pdf->AddPage();

        // Tambahkan paragraf
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Ln(35);
        
        $pdf->Cell(0, 10, 'Surat Pengajuan Prestasi', 0, 1, 'C');
        $pdf->Ln(10);
        $pdf->Image(BASEURL.'/img/favicon/favicon.png', 175, 23 , 11, 0);
        $pdf->Image(BASEURL.'/img/pcrlogo.png', 14, 17, 70 ,0);

        $pdf->SetFont('Arial', '', 12);

        // Menyiapkan header dan data transaksi
        $pdf->SetX(15);
        $pdf->MultiCell(0, 10, 'Yth. Biro Administrasi Akademik dan Kemahasiswaan.', 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 10, 'Politeknik Caltex Riau.', 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 10, '', 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 0, 'Saya ingin mengajukan prestasi kampus yang telah saya raih:', 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 10, '', 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 7, "1. Nama                                          : " . $data['data']['nama_lengkap'] . " ", 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 7, "2. NIM Anda                                    : " . $data['data']['nim'] . " ", 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 7, "3. Program Studi Anda                    : " . $data['data']['prodi'] . " ", 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 7, "4. Nama Prestasi atau Kegiatan      : " . $data['data']['nama_prestasi'] . " ", 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 7, "5. Kategori                                       : " . $data['data']['kategori'] . " ", 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 7, "6. Tingkat                                         : " . $data['data']['tingkat'] . " ", 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 7, "7. Juara                                            : " . $data['data']['juara'] . " ", 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 7, "8. Tanggal atau Periode Kegiatan   : " . $data['data']['tanggal'] . " ", 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 5, '', 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 7, 'Saya berharap prestasi ini dapat dipertimbangkan. Terima kasih atas perhatian dan kesempatan ini.', 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 5, '', 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 7, 'Hormat saya,', 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 7, "" . $data['data']['nama_lengkap'] . "", 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 7, "" . $data['data']['nim'] . "", 0, 'J');
        $pdf->SetX(15);
        $pdf->MultiCell(0, 7, "" . $data['data']['prodi'] . "", 0, 'J');

        $pdf->setY(210);
        $pdf->SetX(15);
        $pdf->MultiCell(53,30, 'BAAK' ,0,'C');

        $pdf->setY(210);
        $pdf->SetX(15);
        $pdf->MultiCell(300,30, 'Kaprodi' ,0,'C');
        $pdf->setY(210);
        $pdf->SetX(15);

        $pdf->setY(210);
        $pdf->SetX(15);
        $pdf->MultiCell(180,66, 'Mahasiswa' ,0,'C');

        $pdf->setY(210);
        $pdf->SetX(15);

        $pdf->Output();
    }
}

?>

