<?php

require_once __DIR__ . "/Database.php";

class Device extends Database
{
    public function __construct()
    {
        Main::isAuth();
    }

    public function get_list_rs_has_master_alarm()
    {
        $list_rs_has_master_alarm = Database::select_c(
            "SELECT users.id, users.nama_rs FROM devices, users WHERE users.id = devices.assign_to_user_id AND devices.jenis = 'master_alarm' GROUP BY users.nama_rs, users.id"
        );

        return [
            "msg" => count($list_rs_has_master_alarm) > 0 ? "success" : "empty",
            "data" => $list_rs_has_master_alarm
        ];
    }

    public function get_list_master_alarm()
    {
        $list_master_alarm = Database::select(
            "devices, users",
            ["devices.id as id", "devices.serial_number as serial_number", "devices.jenis as jenis", "users.nama_rs as nama_rs"],
            "users.id = devices.assign_to_user_id AND jenis = 'master_alarm'" .
            ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : "")
        );

        return [
            "msg" => count($list_master_alarm) > 0 ? "success" : "empty",
            "data" => $list_master_alarm
        ];
    }

    public function get_list_master_alarm_v2()
    {
        $list_master_alarm = Database::select_n(
            "devices, users",
            ["devices.id as id", "devices.serial_number as serial_number", "devices.jenis as jenis", "users.nama_rs as nama_rs", "users.id as user_id"],
            "users.id = devices.assign_to_user_id AND (jenis = 'master_alarm' OR jenis = 'area_alarm')" .
            ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : "")
        );

        $data = [];
        foreach ($list_master_alarm as $k => $v) {
            $data[$v['user_id']]["nama"] = $v["nama_rs"];
            $data[$v['user_id']]["devices"][] = $v;
        }

        return [
            "msg" => count($list_master_alarm) > 0 ? "success" : "empty",
            "data" => $data
        ];
    }

    public function get_list_medical_vacuum()
    {
        $list_master_alarm = Database::select(
            "devices, users",
            ["devices.id as id", "devices.serial_number as serial_number", "devices.jenis as jenis", "users.nama_rs as nama_rs"],
            "users.id = devices.assign_to_user_id AND jenis = 'medical_vacuum'" .
            ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : "")
        );

        return [
            "msg" => count($list_master_alarm) > 0 ? "success" : "empty",
            "data" => $list_master_alarm
        ];
    }

    public function get_list_rs_user_medical_vacuum_suction()
    {
        $list_user_rs = Database::select_n(
            "users, devices",
            ["users.id as id", "nama_rs"],
            "users.id = devices.assign_to_user_id AND " .
            "devices.jenis = 'medical_vacuum' AND " .
            "users.level = 2" .
            ($this->user_level == 2 ? " AND devices.assign_to_user_id = '$this->user_id'" : "")
        );

        return [
            "msg" => count($list_user_rs) > 0 ? "success" : "empty",
            "data" => $list_user_rs
        ];
    }

    public function get_list_medical_vacuum_suction()
    {
        $list_master_alarm = Database::select_n(
            "devices, users",
            ["devices.id as id", "devices.serial_number as serial_number", "devices.jenis as jenis", "users.nama_rs as nama_rs", "users.id as user_id"],
            "users.id = devices.assign_to_user_id AND jenis = 'medical_vacuum'" .
            ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : "")
        );

        $data = [];
        foreach ($list_master_alarm as $k => $v) {
            $data[$v['user_id']]["nama"] = $v["nama_rs"];
            $data[$v['user_id']]["devices"][] = $v;
        }

        return [
            "msg" => count($list_master_alarm) > 0 ? "success" : "empty",
            "data" => $data
        ];
    }
    public function get_list_medical_gas_compressor()
    {
        $list_master_alarm = Database::select_n(
            "devices, users",
            ["devices.id as id", "devices.serial_number as serial_number", "devices.jenis as jenis", "users.nama_rs as nama_rs", "users.id as user_id"],
            "users.id = devices.assign_to_user_id AND jenis = 'compressed_air'" .
            ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : "")
        );

        $data = [];
        foreach ($list_master_alarm as $k => $v) {
            $data[$v['user_id']]["nama"] = $v["nama_rs"];
            $data[$v['user_id']]["devices"][] = $v;
        }

        return [
            "msg" => count($list_master_alarm) > 0 ? "success" : "empty",
            "data" => $data
        ];
    }

    public function get_nama_ruang_device()
    {
        if (!Main::verify_params(["devices_id"])) {
            http_response_code(400);
            return [];
        }

        $devices_id = Database::esc_str($_POST['devices_id']);
        $nama_ruang = Database::select_n(
            "devices",
            ["nama_ruang"],
            "devices.id = '$devices_id'" .
            ($this->user_level == 2 ? " AND devices.assign_to_user_id = '$this->user_id'" : "")
        );

        return [
            "msg" => count($nama_ruang) > 0 ? "success" : "empty",
            "data" => $nama_ruang[0]["nama_ruang"]
        ];
    }

    public function set_nama_ruang_device()
    {
        if ($this->user_level == 3) {
            http_response_code(403);
            return [];
        }

        if (!Main::verify_params(["devices_id", "nama_ruang"])) {
            http_response_code(400);
            return [];
        }

        $devices_id = Database::esc_str($_POST['devices_id']);
        $update = Database::update(
            "devices",
            ["nama_ruang" => $_POST["nama_ruang"]],
            "id = '$devices_id'" .
            ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : "")
        );

        return [
            "msg" => $update ? "success" : "empty"
        ];
    }

    public function get_list_compressed_air()
    {
        $list_master_alarm = Database::select(
            "devices, users",
            ["devices.id as id", "devices.serial_number as serial_number", "devices.jenis as jenis", "users.nama_rs as nama_rs"],
            "users.id = devices.assign_to_user_id AND jenis = 'compressed_air'" .
            ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : "")
        );

        return [
            "msg" => count($list_master_alarm) > 0 ? "success" : "empty",
            "data" => $list_master_alarm
        ];
    }

    public function get_status_master_alarm()
    {
        if (!Main::verify_params("devices_id")) {
            http_response_code(400);
            return [];
        }

        $devices_id = Database::esc_str($_POST['devices_id']);

        # If device is not mentioned get the first device
        // if ($devices_id == "") {
        //     $devices = Database::select_n(
        //         "devices",
        //         ["id"],
        //         "(jenis = 'master_alarm' OR jenis = 'area_alarm')" .
        //         ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : ""),
        //         "",
        //         "1"
        //     );

        //     if (count($devices) == 0) {
        //         return ["msg" => "not_exist"];
        //     }

        //     $devices_id = $devices["id"];
        // }

        $data_devices = Database::select_n(
            "devices",
            ["id", "serial_number", "jenis"],
            "id = '$devices_id'" .
            ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : "")
        );

        # Check if device exist and has right for it
        if (count($data_devices) == 0) {
            return ["msg" => "empty"];
        }

        $jenis_device = $data_devices[0]["jenis"];

        $table_val = $jenis_device == "master_alarm" ? "devices_master_alarm_value" : "devices_area_alarm_value";
        $table_set = $jenis_device == "master_alarm" ? "devices_master_alarm_setting" : "devices_area_alarm_setting";

        $table_params_val = [
            "IF (updated>(NOW()-INTERVAL 1 MINUTE),'1','0') as online",
            "oxy",
            "nit_oxi",
            "med_air",
            "vac",
            "ins_air",
            "cb_dio"
        ];

        if ($jenis_device == "master_alarm") {
            array_push($table_params_val, "oxy_man_empty");
            array_push($table_params_val, "nit_oxi_man_empty");
            array_push($table_params_val, "cb_dio_man_empty");
        }

        $devices_master_alarm_value = Database::select(
            $table_val,
            $table_params_val,
            "devices_id = '$devices_id'"
        );

        $devices_master_alarm_setting = Database::select(
            $table_set,
            [
                "oxy_vl_l",
                "oxy_l_n",
                "oxy_n_h",
                "nit_oxi_vl_l",
                "nit_oxi_l_n",
                "nit_oxi_n_h",
                "med_air_vl_l",
                "med_air_l_n",
                "med_air_n_h",
                "ins_air_vl_l",
                "ins_air_l_n",
                "ins_air_n_h",
                "cb_dio_vl_l",
                "cb_dio_l_n",
                "cb_dio_n_h",
                "vac_vl_n",
                "enable_oxy",
                "enable_nit_oxi",
                "enable_med_air",
                "enable_vac",
                "enable_ins_air",
                "enable_cb_dio"
            ],
            "devices_id = '$devices_id'"
        );

        return [
            "msg" => count($devices_master_alarm_value) > 0 ? "success" : "empty",
            "data" => [
                "info" => $data_devices[0]["serial_number"],
                "value" => $devices_master_alarm_value,
                "limit" => $devices_master_alarm_setting
            ]
        ];
    }

    public function get_status_engine()
    {
        $device_id = "0";
        $jenis = Main::verify_params("jenis") ? Database::esc_str($_POST['jenis']) : "compressed_air";
        $serial_number = "";
        $device_checked = false;
        // Is request present
        if (Main::verify_params("id") && $_POST['id'] != "") {
            // Use requested id
            $device_id = Database::esc_str($_POST['id']);
        } else {
            // If not use available device
            $get_first_device = Database::select(
                "devices",
                ["id", "serial_number"],
                "jenis = '$jenis' " .
                ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : ""),
                "",
                "1"
            );

            if (count($get_first_device) == 0) {
                return [
                    "msg" => "empty",
                    "dbg" => $get_first_device
                ];
            }

            $device_id = $get_first_device["id"];
            $serial_number = $get_first_device["serial_number"];
            $device_checked = true;
        }

        if (!$device_checked) {
            // Check if device is actually exist
            $device_exist = Database::select(
                "devices",
                ["id", "serial_number"],
                "jenis = '$jenis' AND id = '$device_id'" .
                ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : "")
            );

            // If device is not exist no need futher
            if (count($device_exist) == 0) {
                return ["msg" => "empty"];
            }

            $serial_number = $device_exist["serial_number"];
        }

        // Get data engine 1
        $status_engine_1 = Database::select(
            "devices_compressed_air_medical_vacuum_engine_1_status",
            [
                "on_off",
                "emergency",
                "warning",
                "load_status_warning",
                "phase_status_failure",
                "hour_meter",
                "temp",
                "IF (updated>(NOW()-INTERVAL 1 MINUTE),'1','0') as online",
                "gas_value"
            ],
            "devices_id = '$device_id'"
        );

        // If no data engine 1, create it.
        if (count($status_engine_1) == 0) {
            if (
                Database::single_insert(
                    "devices_compressed_air_medical_vacuum_engine_1_status",
                    ["devices_id" => $device_id]
                ) === FALSE
            ) {
                http_response_code(500);
                return ["msg" => "failed creating data engine 1"];
            }

            // Re get the data
            $status_engine_1 = Database::select(
                "devices_compressed_air_medical_vacuum_engine_1_status",
                [
                    "on_off",
                    "emergency",
                    "warning",
                    "load_status_warning",
                    "phase_status_failure",
                    "hour_meter",
                    "temp",
                    "IF(updated>(NOW()-INTERVAL 1 MINUTE),'1','0') as online",
                    "gas_value"
                ],
                "devices_id = '$device_id'"
            );
        }


        $status_engine_2 = Database::select(
            "devices_compressed_air_medical_vacuum_engine_2_status",
            [
                "on_off",
                "emergency",
                "warning",
                "load_status_warning",
                "phase_status_failure",
                "hour_meter",
                "temp",
                "IF(updated>(NOW()-INTERVAL 1 MINUTE),'1','0') as online",
                "gas_value"
            ],
            "devices_id = '$device_id'"
        );

        // If no data engine 2, create it.
        if (count($status_engine_2) == 0) {
            if (
                Database::single_insert(
                    "devices_compressed_air_medical_vacuum_engine_2_status",
                    ["devices_id" => $device_id]
                ) === FALSE
            ) {
                http_response_code(500);
                return ["msg" => "failed creating data engine 2"];
            }

            // Re get the data
            $status_engine_2 = Database::select(
                "devices_compressed_air_medical_vacuum_engine_2_status",
                [
                    "on_off",
                    "emergency",
                    "warning",
                    "load_status_warning",
                    "phase_status_failure",
                    "hour_meter",
                    "temp",
                    "IF(updated>(NOW()-INTERVAL 1 MINUTE),'1','0') as online",
                    "gas_value"
                ],
                "devices_id = '$device_id'"
            );
        }

        return [
            "msg" => (count($status_engine_1) > 0 && count($status_engine_2) > 0) ? "success" : "empty",
            "data" => [
                "id" => $device_id,
                "serial_number" => $serial_number,
                "engine1" => $status_engine_1,
                "engine2" => $status_engine_2
            ]
        ];
    }

    public function get_maintenance_form_list()
    {
        if (!Main::verify_params(["id"])) {
            http_response_code(400);
            return [];
        }

        $id_device = Database::esc_str($_POST['id']);

        // If user is admin_rs, check if the devices is rightfully owner
        if ($this->user_level == 2) {
            if (
                count(
                    Database::select(
                        "devices",
                        ["id"],
                        "id = '$id_device' AND assign_to_user_id = '$this->user_id'"
                    )
                ) == 0
            ) {
                http_response_code(403);
                return [];
            }
        }

        $page_size = isset($_POST['size']) && is_numeric($_POST['size']) ? $_POST['size'] : 10;
        $page_number = isset($_POST['page']) && is_numeric($_POST['page']) ? $_POST['page'] : 1;
        $start_index = ($page_number - 1) * $page_size;

        $total_form = Database::select(
            "maintenance_form",
            ["COUNT(id) as total"],
            "devices_id = '$id_device'"
        )['total'];

        $data_maintenance = Database::select(
            "maintenance_form",
            ["id", "created", "nama_penanggung_jawab"],
            "devices_id = '$id_device'",
            "id DESC",
            $start_index . "," . $page_size
        );

        return [
            "msg" => count($data_maintenance) > 0 ? "success" : "empty",
            "total_data" => $total_form,
            "page_number" => $page_number,
            "page_size" => $page_size,
            "max_page" => ceil($total_form / $page_size),
            "data" => $data_maintenance
        ];
    }

    public function get_maintenance_log_form_list()
    {
        if (!Main::verify_params(["id"])) {
            http_response_code(400);
            return [];
        }

        $id_device = Database::esc_str($_POST['id']);

        // If user is admin_rs, check if the devices is rightfully owner
        if ($this->user_level == 2) {
            if (
                count(
                    Database::select(
                        "devices",
                        ["id"],
                        "id = '$id_device' AND assign_to_user_id = '$this->user_id'"
                    )
                ) == 0
            ) {
                http_response_code(403);
                return [];
            }
        }

        $page_size = isset($_POST['size']) && is_numeric($_POST['size']) ? $_POST['size'] : 10;
        $page_number = isset($_POST['page']) && is_numeric($_POST['page']) ? $_POST['page'] : 1;
        $start_index = ($page_number - 1) * $page_size;

        $total = Database::select(
            "maintenance_log_user, users",
            ["COUNT(*) as total"],
            "devices_id = '$id_device' AND users.id = maintenance_log_user.users_id"
        );

        $total_form = 0;
        if (count($total) > 0) {
            $total_form = $total['total'];
        }

        $data_maintenance = Database::select_n(
            "maintenance_log_user, users",
            ["maintenance_log_user.id as id", "maintenance_log_user.id_maintenance_form as id_maintenance_form", "maintenance_log_user.created as created", "users.nama_rs as username", "catatan", "ipaddress"],
            "devices_id = '$id_device' AND users.id = maintenance_log_user.users_id",
            "id DESC",
            $start_index . "," . $page_size
        );

        if (count($data_maintenance) > 0) {
            // if (is_array($data_maintenance)) {
            foreach ($data_maintenance as $k => $v) {
                if (strlen($v['catatan']) > 20) {
                    $data_maintenance[$k]['catatan'] = (substr($v['catatan'], 0, 20) . "...");
                }
            }
            // } else {
            //     if (strlen($data_maintenance['catatan']) > 20) {
            //         $data_maintenance['catatan'] = substr($data_maintenance['catatan'], 0, 20) . "...";
            //     }
            // }
        }

        return [
            "msg" => count($data_maintenance) > 0 ? "success" : "empty",
            "total_data" => $total_form,
            "page_number" => $page_number,
            "page_size" => $page_size,
            "max_page" => ceil($total_form / $page_size),
            "data" => $data_maintenance
        ];
    }

    public function get_maintenance_form()
    {
        if (!Main::verify_params(["id"])) {
            http_response_code(400);
            return [];
        }

        $form_id = Database::esc_str($_POST['id']);

        // If user is admin_rs, check if the devices is rightfully owner
        if ($this->user_level == 2) {
            if (
                count(
                    Database::select_n(
                        "devices, maintenance_form",
                        ["maintenance_form.id"],
                        "maintenance_form.id = '$form_id' AND devices.assign_to_user_id = '$this->user_id'"
                    )
                ) == 0
            ) {
                http_response_code(403);
                return [];
            }
        }

        $data_maintenance = Database::select(
            "maintenance_form",
            ["id", "data"],
            "id = '$form_id'"
        );

        $data = [];
        if (count($data_maintenance) > 0) {
            $data = [
                "id" => $data_maintenance["id"],
                "dataForm" => json_decode(urldecode($data_maintenance["data"]), 1)
            ];
        }

        return [
            "msg" => count($data_maintenance) > 0 ? "success" : "empty",
            "data" => $data
        ];
    }

    public function get_replacement_form_list()
    {
        if (!Main::verify_params(["id"])) {
            http_response_code(400);
            return [];
        }

        $id_device = Database::esc_str($_POST['id']);

        // If user is admin_rs, check if the devices is rightfully owner
        if ($this->user_level == 2) {
            if (
                count(
                    Database::select(
                        "devices",
                        ["id"],
                        "id = '$id_device' AND assign_to_user_id = '$this->user_id'"
                    )
                ) == 0
            ) {
                http_response_code(403);
                return [];
            }
        }

        $page_size = isset($_POST['size']) && is_numeric($_POST['size']) ? $_POST['size'] : 10;
        $page_number = isset($_POST['page']) && is_numeric($_POST['page']) ? $_POST['page'] : 1;
        $start_index = ($page_number - 1) * $page_size;

        $total_form = Database::select(
            "replacement_form",
            ["COUNT(id) as total"],
            "devices_id = '$id_device'"
        )['total'];

        $data_replacement_form = Database::select(
            "replacement_form",
            ["id", "created", "nama_penanggung_jawab", "nomor_suku_cadang", "nama_suku_cadang"],
            "devices_id = '$id_device'",
            "id DESC",
            $start_index . "," . $page_size
        );

        return [
            "msg" => count($data_replacement_form) > 0 ? "success" : "empty",
            "total_data" => $total_form,
            "page_number" => $page_number,
            "page_size" => $page_size,
            "max_page" => ceil($total_form / $page_size),
            "data" => $data_replacement_form
        ];
    }

    public function get_last_24_hour_log()
    {
        if (!Main::verify_params(["id"])) {
            http_response_code(400);
            return [];
        }
        $devices_id = Database::esc_str($_POST['id']);

        // # If device is not mentioned get the first device
        // if ($devices_id == "") {
        //     $devices_id = Database::select(
        //         "devices",
        //         ["id"],
        //         "jenis = 'master_alarm'" .
        //         ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : ""),
        //         "",
        //         "1"
        //     )["id"];
        // }

        $data_devices = Database::select(
            "devices",
            ["id"],
            "id = '$devices_id'" .
            ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : "")
        );

        # Check if device exist and has right for it
        if (count($data_devices) == 0) {
            return ["msg" => "empty"];
        }

        $data = Database::select(
            "devices_master_alarm_log",
            [
                // "UNIX_TIMESTAMP(created) * 1000 as created",
                "created",
                "oxy",
                "nit_oxi",
                "med_air",
                "ins_air",
                "cb_dio",
                "vac"
            ],
            "created > (NOW() - INTERVAL 1 DAY) AND devices_id = '$devices_id'",
            "id DESC",
            48
        );

        return [
            "msg" => count($data) > 0 ? "success" : "empty",
            "data" => $data,
            "devices_id" => $devices_id
        ];
    }


    public function get_last_24_hour_log_exel($id)
    {
        $devices_id = Database::esc_str($id);

        # If device is not mentioned get the first device
        if (!is_numeric($devices_id)) {
            $devices_id = Database::select(
                "devices",
                ["id"],
                "jenis = 'master_alarm'" .
                ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : ""),
                "",
                "1"
            )["id"];
        }

        $data_devices = Database::select(
            "devices",
            ["id"],
            "id = '$devices_id'" .
            ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : "")
        );

        # Check if device exist and has right for it
        if (count($data_devices) == 0) {
            return ["msg" => "empty"];
        }

        $data = Database::select(
            "devices_master_alarm_log",
            [
                // "UNIX_TIMESTAMP(created) * 1000 as created",
                "created",
                "oxy",
                "nit_oxi",
                "med_air",
                "ins_air",
                "cb_dio",
                "vac"
            ],
            "devices_id = '$devices_id'",
            "id DESC",
            48
        );

        return $data;
    }

    public function add_form_maintenance()
    {
        if ($this->user_level == 3) {
            http_response_code(403);
            return [];
        }

        if (!Main::verify_params(["id", "dataForm"])) {
            http_response_code(400);
            return [];
        }

        $id_device = Database::esc_str($_POST['id']);

        # Check if device exist
        $data = Database::select("devices", ["id", "assign_to_user_id"], "id = '$id_device'");
        if (count($data) == 0) {
            return ["msg" => "device not found"];
        }

        # Check if has right to add form for this device
        if ($this->user_level == 2) {
            if ($data["assign_to_user_id"] != $this->user_id) {
                http_response_code(403);
                return [];
            }
        }

        $dataForm = urlencode(json_encode($_POST['dataForm']));
        // $dataForm = Database::esc_str(json_encode($_POST['dataForm']));

        $insert = Database::single_insert("maintenance_form", [
            "devices_id" => $id_device,
            "nama_penanggung_jawab" => Database::esc_str($_POST['dataForm']['nama_penanggung_jawab']),
            "data" => $dataForm
        ]);

        if ($insert === TRUE) {
            $catatan = "Menambah form maintenance";
            // foreach ($_POST['dataForm']['pertanyaan'] as $k1 => $v1) {
            //     foreach ($v1 as $k2 => $v2) {
            //         $catatan = $v2;
            //         break;
            //     }
            //     break;
            // }
            $id_form = Database::get_last_insert_id();
            Database::single_insert("maintenance_log_user", [
                "devices_id" => $id_device,
                "id_maintenance_form" => $id_form,
                // "catatan" => "Add maintenance form with id $id_form",
                // "catatan" => $_POST['dataForm']['pompa_catatan'],
                "catatan" => $catatan,
                "users_id" => $this->user_id,
                "ipaddress" => $_SERVER["REMOTE_ADDR"]
            ]);
        }

        return [
            "msg" => $insert === TRUE ? "success" : "failed"
        ];
    }

    // public function edit_form_maintenance()
    // {
    //     // return $_POST['dataForm'];

    //     if ($this->user_level != 1) {
    //         http_response_code(403);
    //         return [];
    //     }

    //     if (!Main::verify_params(["id", "dataForm", "form_id"])) {
    //         http_response_code(400);
    //         return [];
    //     }

    //     $id_device = Database::esc_str($_POST['id']);
    //     $form_id = Database::esc_str($_POST['form_id']);

    //     # Check if device exist
    //     $data = Database::select("devices", ["id", "assign_to_user_id"], "id = '$id_device'");
    //     if (count($data) == 0) {
    //         return ["msg" => "device not found"];
    //     }

    //     # Check if has right to add form for this device
    //     if ($this->user_level == 2) {
    //         if ($data["assign_to_user_id"] != $this->user_id) {
    //             http_response_code(403);
    //             return [];
    //         }
    //     }

    //     $dataForm = urlencode(json_encode($_POST['dataForm']));
    //     // $dataForm = Database::esc_str(json_encode($_POST['dataForm']));

    //     $update = Database::update("maintenance_form", [
    //         "devices_id" => $id_device,
    //         "nama_penanggung_jawab" => Database::esc_str($_POST['dataForm']['nama_penanggung_jawab']),
    //         "data" => $dataForm
    //     ], "id = '$form_id'");

    //     // if ($update === TRUE) {
    //     //     $id_form = Database::get_last_insert_id();
    //     //     Database::single_insert("maintenance_log_user", [
    //     //         "devices_id" => $id_device,
    //     //         "id_maintenance_form" => $id_form,
    //     //         "catatan" => "Edit maintenance form with id $id_form",
    //     //         // "catatan" => $_POST['dataForm']['pompa_catatan'],
    //     //         "users_id" => $this->user_id,
    //     //         "ipaddress" => $_SERVER["REMOTE_ADDR"]
    //     //     ]);
    //     // }

    //     return [
    //         "msg" => $update === TRUE ? "success" : "failed"
    //     ];
    // }

    public function get_maintenance_model()
    {
        if (!Main::verify_params(["id"])) {
            http_response_code(400);
            return [];
        }
        $id_device = Database::esc_str($_POST['id']);

        $data = Database::select(
            "devices",
            ["serial_number"],
            "id = '$id_device'" . ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : "")
        );

        return [
            "msg" => count($data) > 0 ? "success" : "empty",
            "data" => $data
        ];
    }

    public function get_replacement_part_list()
    {
        $data = Database::select_n(
            "replacement_sparepart",
            ["nomor_suku_cadang", "nama_suku_cadang"],
            "",
            "nomor_suku_cadang ASC"
        );

        return [
            "msg" => count($data) > 0 ? "success" : "empty",
            "data" => $data
        ];
    }

    function add_replacement_part()
    {
        if ($this->user_level != 1) {
            http_response_code(403);
            return [];
        }

        if (!Main::verify_params(["nomor_suku_cadang", "nama_suku_cadang"])) {
            http_response_code(400);
            return [];
        }

        $nomor_suku_cadang = Database::esc_str($_POST['nomor_suku_cadang']);

        $check = Database::select_n('replacement_sparepart', [], "nomor_suku_cadang = '$nomor_suku_cadang'");
        if (count($check) != 0) {
            return ["msg" => "already_exist"];
        }

        $part = Database::single_insert('replacement_sparepart', [
            'nomor_suku_cadang' => $_POST['nomor_suku_cadang'],
            'nama_suku_cadang' => $_POST['nama_suku_cadang']
        ]);
        return [
            "msg" => $part === TRUE ? "success" : "failed"
        ];
    }

    function del_replacement_part()
    {
        if ($this->user_level != 1) {
            http_response_code(403);
            return [];
        }

        if (!Main::verify_params(["nomor_suku_cadang"])) {
            http_response_code(400);
            return [];
        }

        $nomor_suku_cadang = Database::esc_str($_POST['nomor_suku_cadang']);
        $part = Database::delete("replacement_sparepart", "nomor_suku_cadang = '$nomor_suku_cadang'");
        return [
            "msg" => $part === TRUE ? "success" : "failed"
        ];
    }

    public function add_form_replacement()
    {
        if ($this->user_level == 3) {
            http_response_code(403);
            return [];
        }

        if (!Main::verify_params(["id", "nomor_suku_cadang", "catatan"])) {
            http_response_code(400);
            return [];
        }

        $id_device = Database::esc_str($_POST['id']);
        $catatan = Database::esc_str($_POST['catatan']);

        # Check if device exist
        $data = Database::select("devices", ["id", "assign_to_user_id"], "id = '$id_device'");
        if (count($data) == 0) {
            return ["msg" => "device not found"];
        }

        # Check if has right to add form for this device
        if ($this->user_level == 2) {
            if ($data["assign_to_user_id"] != $this->user_id) {
                http_response_code(403);
                return [];
            }
        }

        $nomor_suku_cadang = Database::esc_str($_POST['nomor_suku_cadang']);

        $data_suku_cadang = Database::select(
            "replacement_sparepart",
            ["nama_suku_cadang"],
            "nomor_suku_cadang = '$nomor_suku_cadang'"
        );

        if (count($data_suku_cadang) == 0) {
            http_response_code(404);
            return ["msg" => "suku cadang not found"];
        }
        $nama_suku_cadang = $data_suku_cadang["nama_suku_cadang"];

        $insert = Database::single_insert("replacement_form", [
            "devices_id" => $id_device,
            "nama_penanggung_jawab" => $_POST['nama_penanggung_jawab'],
            "nomor_suku_cadang" => $_POST['nomor_suku_cadang'],
            "nama_suku_cadang" => $nama_suku_cadang
        ]);

        if ($insert === TRUE) {
            $id_form = Database::get_last_insert_id();
            Database::single_insert("replacement_log_user", [
                "devices_id" => $id_device,
                "id_replacement_form" => $id_form,
                // "catatan" => "Add replacement form with id $id_form",
                "catatan" => $catatan,
                "users_id" => $this->user_id,
                "ipaddress" => $_SERVER["REMOTE_ADDR"]
            ]);
        }

        return [
            "msg" => $insert === TRUE ? "success" : "failed"
        ];
    }
    // public function edit_form_replacement()
    // {
    //     if ($this->user_level != 1) {
    //         http_response_code(403);
    //         return [];
    //     }

    //     if (!Main::verify_params(["form_id", "nama_penanggung_jawab", "nomor_suku_cadang", "catatan"])) {
    //         http_response_code(400);
    //         return [];
    //     }

    //     $form_id = Database::esc_str($_POST['form_id']);
    //     $catatan = Database::esc_str($_POST['catatan']);
    //     $nama_penanggung_jawab = Database::esc_str($_POST['nama_penanggung_jawab']);

    //     # Check if device exist
    //     // $data = Database::select("devices", ["id", "assign_to_user_id"], "id = '$id_device'");
    //     // if (count($data) == 0) {
    //     //     return ["msg" => "device not found"];
    //     // }

    //     $nomor_suku_cadang = Database::esc_str($_POST['nomor_suku_cadang']);

    //     $data_suku_cadang = Database::select(
    //         "replacement_sparepart",
    //         ["nama_suku_cadang"],
    //         "nomor_suku_cadang = '$nomor_suku_cadang'"
    //     );

    //     if (count($data_suku_cadang) == 0) {
    //         http_response_code(404);
    //         return ["msg" => "suku cadang not found"];
    //     }

    //     $nama_suku_cadang = $data_suku_cadang["nama_suku_cadang"];

    //     $update = Database::update("replacement_form", [
    //         "nama_penanggung_jawab" => $_POST['nama_penanggung_jawab'],
    //         "nomor_suku_cadang" => $_POST['nomor_suku_cadang'],
    //         "nama_suku_cadang" => $nama_suku_cadang
    //     ], "id = '$form_id'");

    //     if ($update) {
    //         Database::update("replacement_log_user", [
    //             "id_replacement_form" => $form_id,
    //             "catatan" => $catatan,
    //             // "users_id" => $this->user_id,
    //             // "ipaddress" => $_SERVER["REMOTE_ADDR"]
    //         ], "id_replacement_form = '$form_id'");
    //     }

    //     return [
    //         "msg" => $update === TRUE ? "success" : "failed"
    //     ];
    // }

    public function get_replacement_log_form_list()
    {
        if (!Main::verify_params(["id"])) {
            http_response_code(400);
            return [];
        }

        $id_device = Database::esc_str($_POST['id']);

        // If user is admin_rs, check if the devices is rightfully owner
        if ($this->user_level == 2) {
            if (
                count(
                    Database::select(
                        "devices",
                        ["id"],
                        "id = '$id_device' AND assign_to_user_id = '$this->user_id'"
                    )
                ) == 0
            ) {
                http_response_code(403);
                return [];
            }
        }

        $page_size = isset($_POST['size']) && is_numeric($_POST['size']) ? $_POST['size'] : 10;
        $page_number = isset($_POST['page']) && is_numeric($_POST['page']) ? $_POST['page'] : 1;
        $start_index = ($page_number - 1) * $page_size;

        $total = Database::select(
            "replacement_log_user, users",
            ["COUNT(*) as total"],
            "devices_id = '$id_device' AND users.id = replacement_log_user.users_id"
        );

        $total_form = 0;
        if (count($total) > 0) {
            $total_form = $total['total'];
        }

        $data_maintenance = Database::select_n(
            "replacement_log_user, users",
            ["replacement_log_user.id as id", "replacement_log_user.created as created", "users.nama_rs as username", "catatan", "ipaddress", "replacement_log_user.id_replacement_form as id_replacement_form"],
            "devices_id = '$id_device' AND users.id = replacement_log_user.users_id",
            "id DESC",
            $start_index . "," . $page_size
        );

        if (count($data_maintenance) > 0) {
            // if (is_array($data_maintenance)) {
            foreach ($data_maintenance as $k => $v) {
                if (strlen($v['catatan']) > 20) {
                    $data_maintenance[$k]['catatan'] = (substr($v['catatan'], 0, 20) . "...");
                }
            }
            // } 
            // else {
            //     if (strlen($data_maintenance['catatan']) > 20) {
            //         $data_maintenance['catatan'] = substr($data_maintenance['catatan'], 0, 20) . "...";
            //     }
            // }
        }

        return [
            "msg" => count($data_maintenance) > 0 ? "success" : "empty",
            "total_data" => $total_form,
            "page_number" => $page_number,
            "page_size" => $page_size,
            "max_page" => ceil($total_form / $page_size),
            "data" => $data_maintenance
        ];
    }

    public function get_replacement_detail()
    {
        if (!Main::verify_params(["id"])) {
            http_response_code(400);
            return [];
        }
        $id_form = Database::esc_str($_POST['id']);

        $data = Database::select(
            "replacement_form, replacement_log_user",
            ["nama_penanggung_jawab", "nomor_suku_cadang", "nama_suku_cadang", "replacement_log_user.catatan"],
            "replacement_log_user.id_replacement_form = replacement_form.id AND replacement_form.id = '$id_form'"
        );

        return [
            "msg" => count($data) > 0 ? "success" : "empty",
            "data" => $data
        ];
    }

    public function get_access()
    {
        $access = [
            "ma_access" => 0,
            "ca_access" => 0,
            "mv_access" => 0,
        ];

        # Check if user is non admin rs
        if ($this->user_level != 2) {
            $access['ma_access'] = true;
            $access['ca_access'] = true;
            $access['mv_access'] = true;
            return [
                "msg" => "success",
                "data" => $access
            ];
        }

        $access['ma_access'] = Database::select(
            "devices",
            ["COUNT(`jenis`) as access"],
            "assign_to_user_id = '$this->user_id' AND jenis = 'master_alarm'"
        )['access'] > 0;
        $access['ca_access'] = Database::select(
            "devices",
            ["COUNT(`jenis`) as access"],
            "assign_to_user_id = '$this->user_id' AND jenis = 'compressed_air'"
        )['access'] > 0;
        $access['mv_access'] = Database::select(
            "devices",
            ["COUNT(`jenis`) as access"],
            "assign_to_user_id = '$this->user_id' AND jenis = 'medical_vacuum'"
        )['access'] > 0;

        return [
            "msg" => "success",
            "data" => $access
        ];
    }

    function get_available_jenis_devices()
    {
        $devices = Database::select_n(
            "devices",
            ['jenis'],
            ($this->user_level == 2 ? "assign_to_user_id = '$this->user_id'" : "1") . " GROUP BY jenis"
        );
        return [
            "msg" => count($devices) > 0 ? "success" : "empty",
            "data" => $devices
        ];
    }

    function get_form_structure_maintenance()
    {
        $form = Database::select_n(
            "structure_form_maintenance",
            ['data_form'],
            'id_form = 1'
        );
        return [
            "msg" => count($form) > 0 ? "success" : "empty",
            "data" => $form[0]['data_form']
        ];
    }
    function set_form_structure_maintenance()
    {
        if ($this->user_level != 1) {
            http_response_code(403);
            return [];
        }

        if (!Main::verify_params(["form_structures"])) {
            http_response_code(400);
            return [];
        }

        $update = Database::update(
            'structure_form_maintenance',
            ['data_form' => $_REQUEST['form_structures']],
            'id_form = 1'
        );
        // $query = "UPDATE structure_form_maintenance SET data_form = '";
        // $query .= Database::esc_str($_POST['form_structures']);
        // $query .= "' WHERE id_form = 1";
        // $update = Database::qry($query);

        return [
            "msg" => $update ? "success" : "empty"
        ];
    }
}
