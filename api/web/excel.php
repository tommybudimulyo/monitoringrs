<?php
if (!isset($_REQUEST['id'])) {
    http_response_code(400);
    die();
}

$id = $_REQUEST['id'];

require_once __DIR__ . "/../class/Device.php";
$device = new Device();

$data = $device->get_last_24_hour_log_exel($id);
$export = [
    ['Waktu', 'Oxygen', 'Nitrous Oxide', 'Medical Air', 'Instrument Air', 'Carbon Dioxide', 'Vacuum']
];

// // Header from key
// foreach ($data as $k1 => $v1) {
//     $_keyArr = [];
//     foreach ($v1 as $k2 => $v2) {
//         $_keyArr[] = $k2;
//     }
//     $export[] = $_keyArr;
//     break;
// }

// Body data
foreach ($data as $k1 => $v1) {
    $_dataArr = [];
    foreach ($v1 as $k2 => $v2) {
        $_dataArr[] = $v2;
    }
    $export[] = $_dataArr;
}

// Debug
// header('Content-Type: application/json;');
// echo json_encode($export);

require_once __DIR__ . "/../../vendor/autoload.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = new Spreadsheet();
$activeWorksheet = $spreadsheet->getActiveSheet();
$activeWorksheet->setTitle("Data chart");
$activeWorksheet->fromArray($export);

// Redirect output to a client’s web browser (Xlsx)
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="data_chart.xlsx"');
header('Cache-Control: max-age=0');
// If you're serving to IE 9, then the following may be needed
header('Cache-Control: max-age=1');

// If you're serving to IE over SSL, then the following may be needed
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header('Pragma: public'); // HTTP/1.0

$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
$writer->save('php://output');
exit;
