<?php
// ini_set("log_errors", TRUE);
// ini_set('error_log', '/home/u212660426/domains/monitoringrs.id/public_html/api/device/error.log');
if (!isset($_GET['id'])) {
    http_response_code(400);
    die();
}
date_default_timezone_set('Asia/Jakarta');
// $conn = new mysqli("localhost", "u212660426_mamedicalv3", "7A!Q@WEk\$NON", "u212660426_mamedicalv3");
// $conn = new mysqli("localhost", "u362583449_mamedical", "SOz&^po!D1", "u362583449_mamedical");
$conn = new mysqli("localhost", "u212660426_mamedicalv4", "hY5\$Q5;0U", "u212660426_mamedicalv4");
$id = $conn->real_escape_string($_GET['id']);
$sql = "SELECT jenis FROM devices WHERE id = '$id'";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    http_response_code(404);
    die("not_found");
}

$jenis = $result->fetch_assoc()['jenis'];
if ($jenis == "master_alarm") {
    if (
        !isset($_GET['o']) ||
        !isset($_GET['n']) ||
        !isset($_GET['m']) ||
        !isset($_GET['v']) ||
        !isset($_GET['i']) ||
        !isset($_GET['c']) ||
        !isset($_GET['ome']) ||
        !isset($_GET['nome']) ||
        !isset($_GET['cdme'])
    ) {
        http_response_code(400);
        die("parameter tidak lengkap");
    }

    $oxy = $conn->real_escape_string($_GET['o']);
    $nit_oxi = $conn->real_escape_string($_GET['n']);
    $med_air = $conn->real_escape_string($_GET['m']);
    $vac = $conn->real_escape_string($_GET['v']);
    $ins_air = $conn->real_escape_string($_GET['i']);
    $cb_dio = $conn->real_escape_string($_GET['c']);
    $ome = $conn->real_escape_string($_GET['ome']);
    $nome = $conn->real_escape_string($_GET['nome']);
    $cdme = $conn->real_escape_string($_GET['cdme']);

    $sql = "UPDATE devices_master_alarm_value SET updated=NOW(),oxy='$oxy',nit_oxi='$nit_oxi',med_air='$med_air',vac='$vac',ins_air='$ins_air',cb_dio='$cb_dio',oxy_man_empty='$ome',nit_oxi_man_empty='$nome',cb_dio_man_empty='$cdme' WHERE devices_id='$id'";
    if ($conn->query($sql) === FALSE) {
        http_response_code(500);
    }
    $menit = date("i");
    if ($menit % 30 == 0) {
        $sql = "SELECT MINUTE(time) as menit FROM logging_flag WHERE devices_id = '$id'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $last_insert_menit = $result->fetch_assoc()["menit"];
            if ((int) $last_insert_menit != $menit) {
                $sql = "INSERT INTO devices_master_alarm_log (devices_id,oxy,nit_oxi,med_air,ins_air,cb_dio,vac) VALUES ('$id','$oxy','$nit_oxi','$med_air','$ins_air','$cb_dio','$vac')";
                if ($conn->query($sql) === FALSE) {
                    http_response_code(500);
                }
                $sql = "UPDATE logging_flag SET time=NOW() WHERE devices_id = '$id'";
                if ($conn->query($sql) === FALSE) {
                    http_response_code(500);
                }
            }
        } else {
            $sql = "INSERT INTO logging_flag (devices_id, time) VALUES ('$id',now()) ON DUPLICATE KEY UPDATE time=NOW()";
            if ($conn->query($sql) === FALSE) {
                http_response_code(500);
            }
            $sql = "INSERT INTO devices_master_alarm_log (devices_id,oxy,nit_oxi,med_air,ins_air,cb_dio,vac) VALUES ('$id','$oxy','$nit_oxi','$med_air','$ins_air','$cb_dio','$vac')";
            if ($conn->query($sql) === FALSE) {
                http_response_code(500);
            }
        }
    }
    $sql = "SELECT oxy_vl_l,oxy_l_n,oxy_n_h,nit_oxi_vl_l,nit_oxi_l_n,nit_oxi_n_h,med_air_vl_l,med_air_l_n,med_air_n_h,ins_air_vl_l,ins_air_l_n,ins_air_n_h,cb_dio_vl_l,cb_dio_l_n,cb_dio_n_h,vac_vl_n FROM devices_master_alarm_setting WHERE devices_id = '$id'";
    // $sql = "SELECT oxy_vl_l,oxy_n_h,nit_oxi_vl_l,nit_oxi_n_h,med_air_vl_l,med_air_n_h,ins_air_vl_l,ins_air_n_h,cb_dio_vl_l,cb_dio_n_h,vac_vl_n FROM devices_master_alarm_setting WHERE devices_id = '$id'";
    $result = $conn->query($sql);
    if ($result->num_rows == 0) {
        die("no_setting");
    }
    $data = $result->fetch_assoc();
    echo "~";
    echo $data["oxy_vl_l"] . ":";
    // echo $data["oxy_l_n"] . ":";
    echo $data["oxy_n_h"] . ":";
    echo $data["nit_oxi_vl_l"] . ":";
    // echo $data["nit_oxi_l_n"] . ":";
    echo $data["nit_oxi_n_h"] . ":";
    echo $data["med_air_vl_l"] . ":";
    // echo $data["med_air_l_n"] . ":";
    echo $data["med_air_n_h"] . ":";
    echo $data["ins_air_vl_l"] . ":";
    // echo $data["ins_air_l_n"] . ":";
    echo $data["ins_air_n_h"] . ":";
    echo $data["cb_dio_vl_l"] . ":";
    // echo $data["cb_dio_l_n"] . ":";
    echo $data["cb_dio_n_h"] . ":";
    echo $data["vac_vl_n"] . ":";
    echo $data["oxy_l_n"] . ":";
    echo $data["nit_oxi_l_n"] . ":";
    echo $data["med_air_l_n"] . ":";
    echo $data["ins_air_l_n"] . ":";
    echo $data["cb_dio_l_n"] . "#";
} else if ($jenis == "area_alarm") {
    if (
        !isset($_GET['o']) ||
        !isset($_GET['n']) ||
        !isset($_GET['m']) ||
        !isset($_GET['v']) ||
        !isset($_GET['i']) ||
        !isset($_GET['c'])
    ) {
        http_response_code(400);
        die("parameter tidak lengkap");
    }

    $oxy = $conn->real_escape_string($_GET['o']);
    $nit_oxi = $conn->real_escape_string($_GET['n']);
    $med_air = $conn->real_escape_string($_GET['m']);
    $vac = $conn->real_escape_string($_GET['v']);
    $ins_air = $conn->real_escape_string($_GET['i']);
    $cb_dio = $conn->real_escape_string($_GET['c']);

    $sql = "UPDATE devices_area_alarm_value SET updated=NOW(),oxy='$oxy',nit_oxi='$nit_oxi',med_air='$med_air',vac='$vac',ins_air='$ins_air',cb_dio='$cb_dio' WHERE devices_id='$id'";
    if ($conn->query($sql) === FALSE) {
        http_response_code(500);
    }
    $menit = date("i");
    if ($menit % 30 == 0) {
        $sql = "SELECT MINUTE(time) as menit FROM logging_flag WHERE devices_id = '$id'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $last_insert_menit = $result->fetch_assoc()["menit"];
            if ((int) $last_insert_menit != $menit) {
                $sql = "INSERT INTO devices_area_alarm_log (devices_id,oxy,nit_oxi,med_air,ins_air,cb_dio,vac) VALUES ('$id','$oxy','$nit_oxi','$med_air','$ins_air','$cb_dio','$vac')";
                if ($conn->query($sql) === FALSE) {
                    http_response_code(500);
                }
                $sql = "UPDATE logging_flag SET time=NOW() WHERE devices_id = '$id'";
                if ($conn->query($sql) === FALSE) {
                    http_response_code(500);
                }
            }
        } else {
            $sql = "INSERT INTO logging_flag (devices_id, time) VALUES ('$id',now()) ON DUPLICATE KEY UPDATE time=NOW()";
            if ($conn->query($sql) === FALSE) {
                http_response_code(500);
            }
            $sql = "INSERT INTO devices_area_alarm_log (devices_id,oxy,nit_oxi,med_air,ins_air,cb_dio,vac) VALUES ('$id','$oxy','$nit_oxi','$med_air','$ins_air','$cb_dio','$vac')";
            if ($conn->query($sql) === FALSE) {
                http_response_code(500);
            }
        }
    }
    $sql = "SELECT oxy_vl_l,oxy_l_n,oxy_n_h,nit_oxi_vl_l,nit_oxi_l_n,nit_oxi_n_h,med_air_vl_l,med_air_l_n,med_air_n_h,ins_air_vl_l,ins_air_l_n,ins_air_n_h,cb_dio_vl_l,cb_dio_l_n,cb_dio_n_h,vac_vl_n FROM devices_area_alarm_setting WHERE devices_id = '$id'";
    // $sql = "SELECT oxy_vl_l,oxy_n_h,nit_oxi_vl_l,nit_oxi_n_h,med_air_vl_l,med_air_n_h,ins_air_vl_l,ins_air_n_h,cb_dio_vl_l,cb_dio_n_h,vac_vl_n FROM devices_master_alarm_setting WHERE devices_id = '$id'";
    $result = $conn->query($sql);
    if ($result->num_rows == 0) {
        die("no_setting");
    }
    $data = $result->fetch_assoc();
    echo "~";
    echo $data["oxy_vl_l"] . ":";
    echo $data["oxy_l_n"] . ":";
    echo $data["oxy_n_h"] . ":";
    echo $data["nit_oxi_vl_l"] . ":";
    echo $data["nit_oxi_l_n"] . ":";
    echo $data["nit_oxi_n_h"] . ":";
    echo $data["med_air_vl_l"] . ":";
    echo $data["med_air_l_n"] . ":";
    echo $data["med_air_n_h"] . ":";
    echo $data["ins_air_vl_l"] . ":";
    echo $data["ins_air_l_n"] . ":";
    echo $data["ins_air_n_h"] . ":";
    echo $data["cb_dio_vl_l"] . ":";
    echo $data["cb_dio_l_n"] . ":";
    echo $data["cb_dio_n_h"] . ":";
    echo $data["vac_vl_n"] . "#";
} else if ($jenis == "compressed_air" || $jenis == "medical_vacuum") {
    if (
        !isset($_GET['o1']) ||
        !isset($_GET['e1']) ||
        !isset($_GET['w1']) ||
        !isset($_GET['l1']) ||
        !isset($_GET['p1']) ||
        !isset($_GET['h1']) || 
        !isset($_GET['t1']) ||
        !isset($_GET['o2']) ||
        !isset($_GET['e2']) ||
        !isset($_GET['w2']) ||
        !isset($_GET['l2']) ||
        !isset($_GET['p2']) ||
        !isset($_GET['h2']) ||
        !isset($_GET['t2'])
        || !isset($_GET['g'])
    ) {
        http_response_code(400);
        die("miss");
    }

    $on_off = $conn->real_escape_string($_GET['o1']);
    $emergency = $conn->real_escape_string($_GET['e1']);
    $warning = $conn->real_escape_string($_GET['w1']);
    $load_status_warning = $conn->real_escape_string($_GET['l1']);
    $phase_status_failure = $conn->real_escape_string($_GET['p1']);
    $hour_meter = $conn->real_escape_string($_GET['h1']);
    $temp = $conn->real_escape_string($_GET['t1']);
    $gas_value = $conn->real_escape_string($_GET['g']);

    $sql = "UPDATE devices_compressed_air_medical_vacuum_engine_1_status SET updated=NOW(),on_off='$on_off',emergency='$emergency',warning='$warning',load_status_warning='$load_status_warning',phase_status_failure='$phase_status_failure',hour_meter='$hour_meter',temp='$temp',gas_value='$gas_value' WHERE devices_id = '$id'";
    // $sql = "UPDATE devices_compressed_air_medical_vacuum_engine_1_status SET updated=NOW(),on_off='$on_off',emergency='$emergency',warning='$warning',load_status_warning='$load_status_warning',phase_status_failure='$phase_status_failure',hour_meter='$hour_meter',temp='$temp' WHERE devices_id = '$id'";
    // if (isset($_GET['g']) && is_numeric($_GET['g'])) {
        // $gas_value = $conn->real_escape_string($_GET['g']);
        // $sql = "UPDATE devices_compressed_air_medical_vacuum_engine_1_status SET updated=NOW(),on_off='$on_off',emergency='$emergency',warning='$warning',load_status_warning='$load_status_warning',phase_status_failure='$phase_status_failure',hour_meter='$hour_meter',temp='$temp',gas_value='$gas_value' WHERE devices_id = '$id'";
    // }
    if ($conn->query($sql) === FALSE) {
        http_response_code(500);
        die("err");
    }

    $on_off = $conn->real_escape_string($_GET['o2']);
    $emergency = $conn->real_escape_string($_GET['e2']);
    $warning = $conn->real_escape_string($_GET['w2']);
    $load_status_warning = $conn->real_escape_string($_GET['l2']);
    $phase_status_failure = $conn->real_escape_string($_GET['p2']);
    $hour_meter = $conn->real_escape_string($_GET['h2']);
    $temp = $conn->real_escape_string($_GET['t2']);

    $sql = "UPDATE devices_compressed_air_medical_vacuum_engine_2_status SET updated=NOW(),on_off='$on_off',emergency='$emergency',warning='$warning',load_status_warning='$load_status_warning',phase_status_failure='$phase_status_failure',hour_meter='$hour_meter',temp='$temp' WHERE devices_id = '$id'";
    if (isset($_GET['g']) && is_numeric($_GET['g'])) {
        $gas_value = $conn->real_escape_string($_GET['g']);
        $sql = "UPDATE devices_compressed_air_medical_vacuum_engine_2_status SET updated=NOW(),on_off='$on_off',emergency='$emergency',warning='$warning',load_status_warning='$load_status_warning',phase_status_failure='$phase_status_failure',hour_meter='$hour_meter',temp='$temp',gas_value='$gas_value' WHERE devices_id = '$id'";
    }
    if ($conn->query($sql) === FALSE) {
        http_response_code(500);
        die("err");
    }
    echo "ok";
} else {
    http_response_code(400);
    die();
}
$conn->query("UPDATE devices SET updated = NOW() WHERE id = '$id'");
$conn->close();
