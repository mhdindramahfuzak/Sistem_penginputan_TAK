<?php
require_once '<?= BASEURL ?>/vendor/autoload.php';


use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

// Create a new Spreadsheet object
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set the column headers
$sheet->setCellValue('A1', 'Nim');
$sheet->setCellValue('B1', 'Nama');
$sheet->setCellValue('C1', 'Tanggal Lahir');

// Retrieve data from the database
$conn = mysqli_connect("localhost", "root", "", "db_kampus");
$data = mysqli_query($conn, "SELECT * FROM tabel_mahasiswa");

// Populate the spreadsheet with data
$row = 2; // Start from row 2
while ($dt = mysqli_fetch_array($data)) {
    $sheet->setCellValue('A' . $row, $dt['nim']);
    $sheet->setCellValue('B' . $row, $dt['nama']);
    $sheet->setCellValue('C' . $row, $dt['tanggal_lahir']);
    $row++;
}

// Apply table formatting
$tableStyle = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        ],
    ],
];
$sheet->getStyle('A1:C' . ($row - 1))->applyFromArray($tableStyle);
$sheet->getStyle('A1:C1')->getFont()->setBold(true);

// Auto-fit column widths
foreach (range('A', 'C') as $column) {
    $sheet->getColumnDimension($column)->setAutoSize(true);
}

// Create a Writer object for XLS format
$writer = new Xls($spreadsheet);

// Set the appropriate headers for Excel file download
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="Data_Mahasiswa.xls"');
header('Cache-Control: max-age=0');

// Write the spreadsheet to the output
$writer->save('php://output');
exit;
?>