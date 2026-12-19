
<?php
session_start();

if (!isset($_SESSION['id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../config/database_pdo.php';
require_once '../vendor/autoload.php';

$db = new Database();

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// Ambil kata pencarian
$tcari = trim($_GET['tcari'] ?? '');
$cari = "%$tcari%";

// Ambil data peminjaman
$query = $db->sql("
    SELECT p.*, u.nama, u.nim
    FROM peminjaman p
    JOIN users u ON p.user_id = u.id
    WHERE p.kode_peminjaman LIKE ?
        OR u.nama LIKE ?
        OR p.keperluan LIKE ?
        OR p.status LIKE ?
        OR DATE_FORMAT(p.tanggal_pinjam, '%d-%m-%Y') LIKE ?
        OR DATE_FORMAT(p.tanggal_kembali, '%d-%m-%Y') LIKE ?
    ORDER BY p.created_at DESC
", [$cari, $cari, $cari, $cari, $cari, $cari]);

$data = $query->fetchAll(PDO::FETCH_ASSOC);

// Buat file Excel
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$sheet->setTitle('Data Peminjaman');

// Judul
$sheet->mergeCells('A1:H1');
$sheet->setCellValue('A1', 'DATA PEMINJAMAN BARANG KAMPUS');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A1')->getAlignment()
    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Header tabel
$header = [
    'No',
    'Kode Peminjaman',
    'Nama Mahasiswa',
    'NIM',
    'Tanggal Pinjam',
    'Tanggal Kembali',
    'Keperluan',
    'Status'
];

$sheet->fromArray($header, null, 'A3');

// Isi data
$no = 1;
$baris = 4;

foreach ($data as $row) {
    $sheet->fromArray([
        $no++,
        $row['kode_peminjaman'],
        $row['nama'],
        $row['nim'],
        $row['tanggal_pinjam'],
        $row['tanggal_kembali'],
        $row['keperluan'],
        ucwords(str_replace('_', ' ', $row['status']))
    ], null, 'A' . $baris);

    $baris++;
}

// Styling header
$sheet->getStyle('A3:H3')->applyFromArray([
    'font' => [
        'bold' => true,
        'color' => ['rgb' => 'FFFFFF']
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => '55303B']
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER
    ]
]);

// Atur lebar kolom otomatis
foreach (range('A', 'H') as $kolom) {
    $sheet->getColumnDimension($kolom)->setAutoSize(true);
}

// Aktifkan filter dan kunci header
$sheet->setAutoFilter('A3:H' . max(3, $baris - 1));
$sheet->freezePane('A4');

// Download Excel
$filename = 'Data_Peminjaman_' . date('Y-m-d') . '.xlsx';

// Bersihkan output sebelum mengirim file
if (ob_get_length()) {
    ob_end_clean();
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');
header('Pragma: public');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');

exit;