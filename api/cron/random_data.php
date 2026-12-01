<?php
/* For debugging only!! */

function start_send_data($get_data)
{
    $url = "https://mamedical.alkaira.com/api/device/index.php?" . $get_data;
    // persiapkan curl
    $ch = curl_init();

    // set url 
    curl_setopt($ch, CURLOPT_URL, $url);

    // return the transfer as a string 
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    // $output contains the output string 
    $output = curl_exec($ch);

    // tutup curl 
    curl_close($ch);

    return $output;
}

$d_ma = "id=64";
$d_ma .= "&o=" . rand(0, 8);
$d_ma .= "&n=" . rand(0, 8);
$d_ma .= "&m=" . rand(0, 8);
$d_ma .= "&v=" . rand(0, 8);
$d_ma .= "&i=" . rand(0, 8);
$d_ma .= "&c=" . rand(0, 8);
$d_ma .= "&ome=" . rand(0, 1);
$d_ma .= "&nome=" . rand(0, 1);
$d_ma .= "&cdme=" . rand(0, 1);

start_send_data($d_ma);

$d_aa = "id=65";
$d_aa .= "&o=" . rand(0, 8);
$d_aa .= "&n=" . rand(0, 8);
$d_aa .= "&m=" . rand(0, 8);
$d_aa .= "&v=" . rand(0, 8);
$d_aa .= "&i=" . rand(0, 8);
$d_aa .= "&c=" . rand(0, 8);

start_send_data($d_aa);