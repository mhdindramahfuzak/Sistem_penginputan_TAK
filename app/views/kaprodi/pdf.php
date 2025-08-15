<?php

require_once '../app/libraries/fpdf/fpdf.php';

class PDF extends FPDF
{
    function Header()
    {
        // Judul laporan
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, 'Data Prestasi Mahasiswa', 0, 1, 'C');
        $this->Ln(10);
    }

    // Fungsi untuk membuat tabel data transaksi
    function CreateTable($header, $data)
    {
        // Mengatur font untuk header tabel
        $this->SetFont('Arial', 'B', 12);

        // Menampilkan header tabel
        foreach ($header as $col) {
            $this->Cell(20, 12, $col, 1);
        }
        $this->Ln();

        // Mengatur font untuk isi tabel
        $this->SetFont('Arial', '', 12);

        // Menampilkan data transaksi
        foreach ($data as $row) {
            foreach ($row as $col) {
                $this->Cell(20, 12, $col, 1);
            }
            $this->Ln();
        }
    }
}


$koneksi = mysqli_connect("localhost", "root", "", "sistemprestasi");

$query = mysqli_query($koneksi, "SELECT * FROM prestasi,mahasiswa WHERE prestasi.id_mahasiswa=mahasiswa.id_mahasiswa AND status='Diterima' AND prodi='Teknik Informatika' ORDER BY id_prestasi DESC");

//Inisiasi untuk membuat header kolom
$column_nim = "";
$column_nama_lengkap = "";
$column_nama_prestasi = "";
$column_penyelenggara = "";
$column_tingkat = "";
$column_juara = "";
$column_kategori = "";
$column_angkatan ="";
$column_prodi ="";


//For each row, add the field to the corresponding column
while($row = mysqli_fetch_array($query))
{
    $nim = $row["nim"];
    $nama_lengkap = $row["nama_lengkap"];
    $nama_prestasi = $row["nama_prestasi"];
    $penyelenggara = $row["penyelenggara"];
    $tingkat = $row["tingkat"];
    $juara = $row["juara"];
    $kategori = $row["kategori"];
    $angkatan = $row['angkatan'];
    $prodi = $row["prodi"];
    

    $column_nim = $column_nim.$nim."\n";
    $column_nama_lengkap = $column_nama_lengkap.$nama_lengkap."\n";
    $column_nama_prestasi = $column_nama_prestasi.$nama_prestasi."\n";
    $column_penyelenggara = $column_penyelenggara.$penyelenggara."\n";
    $column_tingkat = $column_tingkat.$tingkat."\n";
    $column_juara = $column_juara.$juara."\n";
    $column_kategori = $column_kategori.$kategori."\n";
    $column_angkatan = $column_angkatan.$angkatan."\n";
    $column_prodi = $column_prodi.$prodi."\n";
    

//Create a new PDF file
$pdf = new FPDF('L','mm',array(297,210)); //L For Landscape / P For Portrait
$pdf->AddPage();

//Menambahkan Gambar
// $pdf->Image('../public/img/favicon/favicon.png',40,40,-89);

$pdf->SetFont('Arial','B',13);
$pdf->Cell(125);
$pdf->Cell(30,10,'DATA PRESTASI MAHASISWA',0,0,'C');
$pdf->Ln();
$pdf->Cell(125);
$pdf->Cell(30,10,'Politeknik Caltex Riau',0,0,'C');
$pdf->Ln();

}
//Fields Name position
$Y_Fields_Name_position = 30;

//First create each Field Name
//Gray color filling each Field Name box
$pdf->SetFillColor(110,180,230);
//Bold Font for Field Name
$pdf->SetFont('Arial','B',10);
$pdf->SetY($Y_Fields_Name_position);
$pdf->SetX(5);
$pdf->Cell(25,8,'Nim',1,0,'C',1);
$pdf->SetX(30);
$pdf->Cell(40,8,'Nama Mahasiswa',1,0,'C',1);
$pdf->SetX(70);
$pdf->Cell(28,8,'Nama Prestasi',1,0,'C',1);
$pdf->SetX(98,5);
$pdf->Cell(25,8,'Penyelenggara',1,0,'C',1);
$pdf->SetX(123);
$pdf->Cell(25,8,'Tingkat',1,0,'C',1);
$pdf->SetX(148);
$pdf->Cell(35,8,'Juara',1,0,'C',1);
$pdf->SetX(183);
$pdf->Cell(27,8,'Kategori',1,0,'C',1);
$pdf->SetX(210);
$pdf->Cell(29,8,'Angkatan',1,0,'C',1);
$pdf->SetX(239);
$pdf->Cell(53,8,'Prodi',1,0,'C',1);
$pdf->Ln();

//Table position, under Fields Name
$Y_Table_Position = 38;

//Now show the columns
$pdf->SetFont('Arial','',10);

$pdf->SetY($Y_Table_Position);
$pdf->SetX(5);
$pdf->MultiCell(25,6,$column_nim,1,'C');

$pdf->SetY($Y_Table_Position);
$pdf->SetX(30);
$pdf->MultiCell(40,6,$column_nama_lengkap,1,'L');

$pdf->SetY($Y_Table_Position);
$pdf->SetX(70);
$pdf->MultiCell(28,6,$column_nama_prestasi,1,'C');

$pdf->SetY($Y_Table_Position);
$pdf->SetX(98,5);
$pdf->MultiCell(25,6,$column_penyelenggara,1,'C');

$pdf->SetY($Y_Table_Position);
$pdf->SetX(123);
$pdf->MultiCell(25,6,$column_tingkat,1,'L');

$pdf->SetY($Y_Table_Position);
$pdf->SetX(148);
$pdf->MultiCell(35,6,$column_juara,1,'C');

$pdf->SetY($Y_Table_Position);
$pdf->SetX(183);
$pdf->MultiCell(27,6,$column_kategori,1,'C');

$pdf->SetY($Y_Table_Position);
$pdf->SetX(210);
$pdf->MultiCell(29,6,$column_angkatan,1,'C');

$pdf->SetY($Y_Table_Position);
$pdf->SetX(239);
$pdf->MultiCell(53,6,$column_prodi,1,'C');

$pdf->Output();
?>


