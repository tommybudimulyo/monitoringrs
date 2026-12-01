<?php

require_once __DIR__ . "/Database.php";

class PressureSetting extends Database
{
    public function __construct()
    {
        Main::isAuth();
    }

    public function get_list_rs_user()
    {
        $list_user_rs = Database::select(
            "users",
            ["id", "nama_rs"],
            "level = 2" . ($this->user_level == 2 ? " AND id = '$this->user_id'" : "")
        );

        return [
            "msg" => count($list_user_rs) > 0 ? "success" : "empty",
            "data" => $list_user_rs
        ];
    }
    public function get_list_rs_user_has_alarm()
    {
        $list_user_rs = Database::select_n(
            "users, devices",
            ["users.id as id", "users.nama_rs as nama_rs"],
            "(devices.jenis = 'master_alarm' OR devices.jenis = 'area_alarm') AND users.level = 2 AND " .
            "users.id = devices.assign_to_user_id" .
            ($this->user_level == 2 ? " AND users.id = '$this->user_id'" : "") .
            " GROUP BY users.id, users.nama_rs "
        );

        return [
            "msg" => count($list_user_rs) > 0 ? "success" : "empty",
            "data" => $list_user_rs
        ];
    }

    public function get_list_jenis_by_rs()
    {
        if (!Main::verify_params(["id"])) {
            http_response_code(400);
            return [];
        }

        $user_id = Database::esc_str($_POST['id']);

        $jenis = Database::select_n("devices", [
            "jenis"
        ], "(jenis = 'master_alarm' OR jenis = 'area_alarm') AND assign_to_user_id = '" .
            ($this->user_level == 2 ? $this->user_id : $user_id) .
            "' GROUP BY jenis");

        return [
            "msg" => count($jenis) > 0 ? "success" : "empty",
            "data" => $jenis
        ];
    }

    public function get_list_devices_by_rs_jenis()
    {
        if (!Main::verify_params(["id", "jenis"])) {
            http_response_code(400);
            return [];
        }

        $user_id = Database::esc_str($_POST['id']);
        $jenis = Database::esc_str($_POST['jenis']);

        $devices = Database::select_n("devices", [
            "id",
            "serial_number"
        ], " assign_to_user_id = '" .
            ($this->user_level == 2 ? $this->user_id : $user_id) .
            "' AND jenis = '$jenis'");

        return [
            "msg" => count($devices) > 0 ? "success" : "empty",
            "data" => $devices
        ];
    }

    public function get_list_device_by_rs_user()
    {
        if (!Main::verify_params(["id"])) {
            http_response_code(400);
            return [];
        }
        $user_id = Database::esc_str($_POST['id']);

        $list_device = Database::select(
            "devices",
            ["id", "jenis", "serial_number"],
            "jenis = 'master_alarm' AND " .
            ($this->user_level == 2 ?
                "assign_to_user_id = '$this->user_id'" :
                "assign_to_user_id = '$user_id'")
        );

        return [
            "msg" => count($list_device) > 0 ? "success" : "empty",
            "data" => $list_device
        ];
    }

    public function get_device_settings_info()
    {
        if (!Main::verify_params(["id"])) {
            http_response_code(400);
            return [];
        }

        $device_id = Database::esc_str($_POST['id']);

        $jenis = Database::select_n("devices", ['jenis'], "id = '$device_id'");

        if (count($jenis) <= 0) {
            http_response_code(404);
            return [];
        }

        $tb_join = $jenis[0]['jenis'] == 'master_alarm' ? 'devices_master_alarm_setting' : 'devices_area_alarm_setting';

        $device_settings = Database::select(
            "devices A LEFT JOIN $tb_join B ON A.id = B.devices_id",
            [
                "jenis",
                "serial_number",
                "nama_ruang",
                "vac_vl_n",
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
                "enable_oxy",
                "enable_nit_oxi",
                "enable_med_air",
                "enable_vac",
                "enable_ins_air",
                "enable_cb_dio"
            ],
            "id = '$device_id'" . ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : "")
        );

        return [
            "msg" => count($device_settings) > 0 ? "success" : "empty",
            "data" => $device_settings
        ];
    }

    public function set_setting_device()
    {
        if (
            !Main::verify_params(
                [
                    "id",
                    "nama_ruang"
                ]
            )
        ) {
            http_response_code(400);
            return [];
        }

        $device_id = Database::esc_str($_POST["id"]);
        $device = Database::select_n("devices", [
            "id",
            "jenis"
        ], "id = '$device_id'" . ($this->user_level == 2 ? " AND assign_to_user_id = '$this->user_id'" : ""));
        if (count($device) <= 0) {
            if ($this->user_level == 2) {
                http_response_code(403);
            }
            return [];
        }
        $device_jenis = $device[0]['jenis'];

        $update_dev = Database::update(
            "devices",
            [
                "nama_ruang" => $_POST["nama_ruang"]
            ],
            "id = '$device_id'"
        );

        $data_update = [];
        $data_log = [
            "users_id" => $this->user_id,
            "devices_id" => $_POST['id'],
            "ipaddress" => $_SERVER["REMOTE_ADDR"],
            "catatan" => "Click untuk lebih detail.",
            "nama_ruang" => $_POST['nama_ruang']
        ];
        $list_params = [
            "vac_vl_n",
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
            "cb_dio_n_h"
        ];
        foreach ($list_params as $_ => $v) {
            $data_log[$v] = $_POST[$v] ?? "";
        }
        if ($this->user_level == 1) {
            $add_params = [
                "enable_oxy",
                "enable_nit_oxi",
                "enable_med_air",
                "enable_ins_air",
                "enable_cb_dio",
                "enable_vac"
            ];
            $list_params = array_merge($list_params, $add_params);
        }
        foreach ($list_params as $_ => $v) {
            if (isset ($_POST[$v])) {
                $data_update[$v] = $_POST[$v];
            }
        }

        $data_insert = $data_update;
        $data_insert['devices_id'] = $_POST['id'];

        $table = "devices_" . $device_jenis . "_setting";
        $update = Database::single_insert(
            $table,
            $data_insert,
            Database::on_duplicate_builder_sql($data_update)
        );


        if ($update === TRUE) {
            # Logging
            Database::single_insert("pressure_setting_changelog", $data_log);
        }

        return [
            "msg" => $update === TRUE ? "success" : "failed",
            "data_insert" => $data_insert,
            "data_update" => $data_update,
            "table" => $table,
            // "status" => $update_dev
        ];
    }
}
