<?php

require_once __DIR__ . "/Database.php";

class Dashboard extends Database
{
    public function __construct()
    {
        Main::isAuth();
    }

    public function get_status_card()
    {
        $total_rs = 1;
        if ($this->user_level != 2) {
            $total_rs = (int) Database::select(
                "users",
                ["COUNT(*) as num_rs"],
                "level = 2"
            )["num_rs"];
        }

        $online_device = (int) Database::select(
            "devices",
            ["COUNT(id) as online"],
            "updated > (NOW() - INTERVAL 5 MINUTE) " .
            ($this->user_level == 2 ? "AND assign_to_user_id = '$this->user_id'" : "")
        )["online"];

        $total_device = (int) Database::select(
            "devices",
            ["COUNT(id) as total"],
            ($this->user_level == 2 ? "assign_to_user_id = '$this->user_id'" : "")
        )["total"];

        return [
            "msg" => "success",
            "data" => [
                "total_rs" => $total_rs,
                "online_device" => $online_device,
                "offline_device" => $total_device - $online_device,
                "total_device" => $total_device
            ]
        ];
    }

    public function get_maps_point()
    {
        $data = Database::select(
            "users",
            ["latitude", "longitude"],
            ($this->user_level == 2 ? "id = '$this->user_id'" : "")
        );

        return [
            "msg" => count($data) > 0 ? "success" : "empty",
            "data" => $data
        ];
    }

    public function get_list_device()
    {
        $data = Database::select_n(
            "users A LEFT JOIN devices B ON A.id = B.assign_to_user_id",
            [
                "B.id as devices_id",
                "B.jenis as jenis",
                "B.serial_number as serial_number",
                "B.updated as updated",
                "A.id as user_id",
                "A.nama_rs as nama_rs",
                "A.alamat_rs as alamat_rs",
                "A.latitude as latitude",
                "A.longitude as longitude"
            ],
            // "users.id = devices.assign_to_user_id" .
            "A.level = 2" .
            ($this->user_level == 2 ? " AND B.assign_to_user_id = '$this->user_id'" : "")
        );

        $sort = [];
        foreach ($data as $k => $v) {
            $sort[$v["user_id"]]["latitude"] = $v["latitude"];
            $sort[$v["user_id"]]["longitude"] = $v["longitude"];
            $sort[$v["user_id"]]["nama_rs"] = $v["nama_rs"];
            $sort[$v["user_id"]]["alamat_rs"] = $v["alamat_rs"];
            if ($v["devices_id"] != "") {
                $sort[$v["user_id"]]["device"][$v["devices_id"]] = [
                    "jenis" => $v["jenis"],
                    "serial_number" => $v["serial_number"],
                    "updated" => $v["updated"],
                ];
                if ($v["jenis"] == 'master_alarm') {
                    $sort[$v["user_id"]]["device"][$v['devices_id']]["data"] = Database::select(
                        'devices_master_alarm_value, devices_master_alarm_setting',
                        [
                            'devices_master_alarm_value.updated AS updated',
                            'devices_master_alarm_value.oxy AS oxy',
                            'devices_master_alarm_value.nit_oxi AS nit_oxi',
                            'devices_master_alarm_value.med_air AS med_air',
                            'devices_master_alarm_value.vac AS vac',
                            'devices_master_alarm_value.ins_air AS ins_air',
                            'devices_master_alarm_value.cb_dio AS cb_dio',
                            'devices_master_alarm_setting.enable_oxy AS enable_oxy',
                            'devices_master_alarm_setting.enable_nit_oxi AS enable_nit_oxi',
                            'devices_master_alarm_setting.enable_med_air AS enable_med_air',
                            'devices_master_alarm_setting.enable_vac AS enable_vac',
                            'devices_master_alarm_setting.enable_ins_air AS enable_ins_air',
                            'devices_master_alarm_setting.enable_cb_dio AS enable_cb_dio'
                        ],
                        "devices_master_alarm_value.devices_id = devices_master_alarm_setting.devices_id AND devices_master_alarm_value.devices_id = '" . $v['devices_id'] . "'"
                    );
                } else if ($v["jenis"] == 'area_alarm') {
                    $sort[$v["user_id"]]["device"][$v['devices_id']]["data"] = Database::select(
                        'devices_area_alarm_value, devices_area_alarm_setting',
                        [
                            'devices_area_alarm_value.updated AS updated',
                            'devices_area_alarm_value.oxy AS oxy',
                            'devices_area_alarm_value.nit_oxi AS nit_oxi',
                            'devices_area_alarm_value.med_air AS med_air',
                            'devices_area_alarm_value.vac AS vac',
                            'devices_area_alarm_value.ins_air AS ins_air',
                            'devices_area_alarm_value.cb_dio AS cb_dio',
                            'devices_area_alarm_setting.enable_oxy AS enable_oxy',
                            'devices_area_alarm_setting.enable_nit_oxi AS enable_nit_oxi',
                            'devices_area_alarm_setting.enable_med_air AS enable_med_air',
                            'devices_area_alarm_setting.enable_vac AS enable_vac',
                            'devices_area_alarm_setting.enable_ins_air AS enable_ins_air',
                            'devices_area_alarm_setting.enable_cb_dio AS enable_cb_dio'
                        ],
                        "devices_area_alarm_value.devices_id = devices_area_alarm_setting.devices_id AND devices_area_alarm_value.devices_id = '" . $v['devices_id'] . "'"
                    );
                }
            }
        }

        return [
            "msg" => count($data) > 0 ? "success" : "empty",
            "data" => $sort
        ];
    }

    function get_devices_rs()
    {
        $devices = Database::select_n(
            "devices",
            ['id', 'jenis', 'nama_ruang'],
            ($this->user_level == 2 ? "assign_to_user_id = '$this->user_id'" : "")
        );

        // return $devices;

        $data = [];

        foreach ($devices as $k => $v) {
            $devices_id = $v['id'];
            $tmp = [
                'id' => $v['id'],
                'nama_ruang' => $v['nama_ruang'],
                'jenis' => $v['jenis'],
            ];
            if (
                $v['jenis'] == 'master_alarm' ||
                $v['jenis'] == 'area_alarm'
            ) {
                $db = $v['jenis'] == 'master_alarm' ?
                    "devices_master_alarm_setting, devices_master_alarm_value" :
                    "devices_area_alarm_setting, devices_area_alarm_value";
                $db_where = $v['jenis'] == 'master_alarm' ?
                    "devices_master_alarm_setting.devices_id" :
                    "devices_area_alarm_setting.devices_id";
                $where = $v['jenis'] == 'master_alarm' ?
                    "devices_master_alarm_setting.devices_id = devices_master_alarm_value.devices_id AND " :
                    "devices_area_alarm_setting.devices_id = devices_area_alarm_value.devices_id AND ";
                $alarm = Database::select_n(
                    $db,
                    [
                        'oxy_vl_l',
                        'oxy_l_n',
                        'oxy_n_h',
                        'nit_oxi_vl_l',
                        'nit_oxi_l_n',
                        'nit_oxi_n_h',
                        'med_air_vl_l',
                        'med_air_l_n',
                        'med_air_n_h',
                        'ins_air_vl_l',
                        'ins_air_l_n',
                        'ins_air_n_h',
                        'cb_dio_vl_l',
                        'cb_dio_l_n',
                        'cb_dio_n_h',
                        'vac_vl_n',
                        'enable_oxy',
                        'enable_nit_oxi',
                        'enable_med_air',
                        'enable_vac',
                        'enable_ins_air',
                        'enable_cb_dio',
                        'oxy',
                        'nit_oxi',
                        'med_air',
                        'vac',
                        'ins_air',
                        'cb_dio'
                    ],
                    $where . $db_where . " = '$devices_id'"
                );

                if (count($alarm) <= 0) {
                    // http_response_code(500);
                    // return ['msg' => $v];
                    continue;
                }

                $enable = $alarm[0];
                if ((int) $enable['enable_oxy'] == 1) {
                    $tmp['data']['oxy'] = $enable['oxy'];
                    $tmp['data']['oxy_vl_l'] = $enable['oxy_vl_l'];
                    $tmp['data']['oxy_l_n'] = $enable['oxy_l_n'];
                    $tmp['data']['oxy_n_h'] = $enable['oxy_n_h'];
                }
                if ((int) $enable['enable_nit_oxi'] == 1) {
                    $tmp['data']['nit_oxi'] = $enable['nit_oxi'];
                    $tmp['data']['nit_oxi_vl_l'] = $enable['nit_oxi_vl_l'];
                    $tmp['data']['nit_oxi_l_n'] = $enable['nit_oxi_l_n'];
                    $tmp['data']['nit_oxi_n_h'] = $enable['nit_oxi_n_h'];
                }
                if ((int) $enable['enable_med_air'] == 1) {
                    $tmp['data']['med_air'] = $enable['med_air'];
                    $tmp['data']['med_air_vl_l'] = $enable['med_air_vl_l'];
                    $tmp['data']['med_air_l_n'] = $enable['med_air_l_n'];
                    $tmp['data']['med_air_n_h'] = $enable['med_air_n_h'];
                }
                if ((int) $enable['enable_vac'] == 1) {
                    $tmp['data']['vac'] = $enable['vac'];
                    $tmp['data']['vac_vl_n'] = $enable['vac_vl_n'];
                }
                if ((int) $enable['enable_ins_air'] == 1) {
                    $tmp['data']['ins_air'] = $enable['ins_air'];
                    $tmp['data']['ins_air_vl_l'] = $enable['ins_air_vl_l'];
                    $tmp['data']['ins_air_l_n'] = $enable['ins_air_l_n'];
                    $tmp['data']['ins_air_n_h'] = $enable['ins_air_n_h'];
                }
                if ((int) $enable['enable_cb_dio'] == 1) {
                    $tmp['data']['cb_dio'] = $enable['cb_dio'];
                    $tmp['data']['cb_dio_vl_l'] = $enable['cb_dio_vl_l'];
                    $tmp['data']['cb_dio_l_n'] = $enable['cb_dio_l_n'];
                    $tmp['data']['cb_dio_n_h'] = $enable['cb_dio_n_h'];
                }
            } else if (
                $v['jenis'] == 'compressed_air' ||
                $v['jenis'] == 'medical_vacuum'
            ) {
                $en1 = Database::select_n(
                    "devices_compressed_air_medical_vacuum_engine_1_status",
                    [
                        'on_off',
                        'load_status_warning',
                        'phase_status_failure',
                        'hour_meter',
                        'gas_value'
                    ],
                    "devices_id = '$devices_id'"
                );
                if (count($en1) <= 0) {
                    http_response_code(500);
                    return [];
                }
                $tmp['data']['engine_1'] = [
                    'on' => $en1[0]['on_off'],
                    'hours' => $en1[0]['hour_meter'],
                    'load_normal' => (int) $en1[0]['load_status_warning'] ? 0 : 1,
                    'phase_normal' => (int) $en1[0]['phase_status_failure'] ? 0 : 1,
                    'gas_value' => $en1[0]['gas_value']
                ];

                $en2 = Database::select_n(
                    "devices_compressed_air_medical_vacuum_engine_2_status",
                    [
                        'on_off',
                        'load_status_warning',
                        'phase_status_failure',
                        'hour_meter',
                        'gas_value'
                    ],
                    "devices_id = '$devices_id'"
                );
                if (count($en2) <= 0) {
                    http_response_code(500);
                    return [];
                }
                $tmp['data']['engine_2'] = [
                    'on' => $en2[0]['on_off'],
                    'hours' => $en2[0]['hour_meter'],
                    'load_normal' => (int) $en2[0]['load_status_warning'] ? 0 : 1,
                    'phase_normal' => (int) $en2[0]['phase_status_failure'] ? 0 : 1,
                    'gas_value' => $en2[0]['gas_value']
                ];

            }
            $data[] = $tmp;
        }

        return [
            'msg' => count($data) > 0 ? 'success' : 'empty',
            'data' => $data
        ];
    }
}
