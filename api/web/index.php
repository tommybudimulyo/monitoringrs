<?php
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', 'err_mamedical.log');

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

if (!isset ($_POST['action'])) {
    http_response_code(400);
    die();
}

if (strpos($_POST['action'], '.') === false) {
    http_response_code(400);
    die();
}

$arr_act = explode('.', $_POST['action']);
$page = trim($arr_act[0]);
$action = trim($arr_act[1]);

$ret = [];

if ($page == "dashboard") {
    require_once __DIR__ . "/../class/Dashboard.php";
    $dashboard = new Dashboard();
    if ($action == "get_status_card") {
        $ret = $dashboard->get_status_card();
    } else if ($action == "get_maps_point") {
        $ret = $dashboard->get_maps_point();
    } else if ($action == "get_list_device") {
        $ret = $dashboard->get_list_device();
    } else if ($action == "get_devices_rs") {
        $ret = $dashboard->get_devices_rs();
    }
} else if ($page == "login") {
    require_once __DIR__ . "/../class/Login.php";
    $login = new Login();
    if ($action == "login") {
        $ret = $login->login();
    } else if ($action == "register") {
        $ret = $login->register();
    } else if ($action == "logout") {
        $ret = $login->logout();
    }
} else if ($page == "device") {
    require_once __DIR__ . "/../class/Device.php";
    $device = new Device();
    if ($action == "get_list_master_alarm") {
        $ret = $device->get_list_master_alarm();
    } else if ($action == "get_list_master_alarm_v2") {
        $ret = $device->get_list_master_alarm_v2();
    } else if ($action == "get_status_master_alarm") {
        $ret = $device->get_status_master_alarm();
    } else if ($action == "get_status_engine") {
        $ret = $device->get_status_engine();
    } else if ($action == "get_maintenance_form_list") {
        $ret = $device->get_maintenance_form_list();
    } else if ($action == "get_maintenance_form") {
        $ret = $device->get_maintenance_form();
    } else if ($action == "get_replacement_form_list") {
        $ret = $device->get_replacement_form_list();
    } else if ($action == "get_last_24_hour_log") {
        $ret = $device->get_last_24_hour_log();
    } else if ($action == "add_form_maintenance") {
        $ret = $device->add_form_maintenance();
    } else if ($action == "get_maintenance_model") {
        $ret = $device->get_maintenance_model();
    } else if ($action == "get_maintenance_log_form_list") {
        $ret = $device->get_maintenance_log_form_list();
    } else if ($action == "get_replacement_part_list") {
        $ret = $device->get_replacement_part_list();
    } else if ($action == "add_form_replacement") {
        $ret = $device->add_form_replacement();
    } else if ($action == "get_replacement_log_form_list") {
        $ret = $device->get_replacement_log_form_list();
    } else if ($action == "get_list_medical_vacuum") {
        $ret = $device->get_list_medical_vacuum();
    } else if ($action == "get_list_compressed_air") {
        $ret = $device->get_list_compressed_air();
    } else if ($action == "get_replacement_detail") {
        $ret = $device->get_replacement_detail();
    } else if ($action == "get_access") {
        $ret = $device->get_access();
    } else if ($action == "get_list_rs_has_master_alarm") {
        $ret = $device->get_list_rs_has_master_alarm();
    } else if ($action == "get_list_rs_user_medical_vacuum_suction") {
        $ret = $device->get_list_rs_user_medical_vacuum_suction();
    } else if ($action == "get_list_medical_vacuum_suction") {
        $ret = $device->get_list_medical_vacuum_suction();
    } else if ($action == "get_nama_ruang_device") {
        $ret = $device->get_nama_ruang_device();
    } else if ($action == "set_nama_ruang_device") {
        $ret = $device->set_nama_ruang_device();
    // } else if ($action == "edit_form_maintenance") {
    //     $ret = $device->edit_form_maintenance();
    // } else if ($action == "edit_form_replacement") {
    //     $ret = $device->edit_form_replacement();
    } else if ($action == "get_available_jenis_devices") {
        $ret = $device->get_available_jenis_devices();
    } else if ($action == "get_list_medical_gas_compressor") {
        $ret = $device->get_list_medical_gas_compressor();
    } else if ($action == "get_form_structure_maintenance") {
        $ret = $device->get_form_structure_maintenance();
    } else if ($action == "set_form_structure_maintenance") {
        $ret = $device->set_form_structure_maintenance();
    } else if ($action == "add_replacement_part") {
        $ret = $device->add_replacement_part();
    } else if ($action == "del_replacement_part") {
        $ret = $device->del_replacement_part();
    }
} else if ($page == "user") {
    require_once __DIR__ . "/../class/UserManagement.php";
    $user = new UserManagement();
    if ($action == "get_list_user") {
        $ret = $user->get_list_user();
    } else if ($action == "get_list_log_user") {
        $ret = $user->get_list_log_user();
    } else if ($action == "add_user") {
        $ret = $user->add_user();
    } else if ($action == "edit_user") {
        $ret = $user->edit_user();
    } else if ($action == "delete_user") {
        $ret = $user->delete_user();
    } else if ($action == "get_list_device") {
        $ret = $user->get_list_device();
    } else if ($action == "get_user_rs_name") {
        $ret = $user->get_user_rs_name();
    } else if ($action == "add_device") {
        $ret = $user->add_device();
    } else if ($action == "edit_device") {
        $ret = $user->edit_device();
    } else if ($action == "get_user_info") {
        $ret = $user->get_user_info();
    } else if ($action == "delete_device") {
        $ret = $user->delete_device();
    } else if ($action == "get_pressure_setting_changelog") {
        $ret = $user->get_pressure_setting_changelog();
    }
} else if ($page == "pressure_setting") {
    require_once __DIR__ . "/../class/PressureSetting.php";
    $pset = new PressureSetting();
    if ($action == "get_list_rs_user")
        $ret = $pset->get_list_rs_user();
    else if ($action == "get_list_device_by_rs_user")
        $ret = $pset->get_list_device_by_rs_user();
    else if ($action == "get_device_settings_info")
        $ret = $pset->get_device_settings_info();
    else if ($action == "set_setting_device")
        $ret = $pset->set_setting_device();
    else if ($action == "get_list_rs_user_has_alarm")
        $ret = $pset->get_list_rs_user_has_alarm();
    else if ($action == "get_list_jenis_by_rs")
        $ret = $pset->get_list_jenis_by_rs();
    else if ($action == "get_list_devices_by_rs_jenis")
        $ret = $pset->get_list_devices_by_rs_jenis();
} else if ($page == "profile") {
    require_once __DIR__ . "/../class/Profile.php";
    $profile = new Profile();
    if ($action == "get_my_user_settings")
        $ret = $profile->get_my_user_settings();
    else if ($action == "update_my_user")
        $ret = $profile->update_my_user();
} else {
    http_response_code(400);
    $ret['msg'] = "wrong action";
}

header('Content-Type: application/json;');
echo json_encode($ret, JSON_NUMERIC_CHECK);
