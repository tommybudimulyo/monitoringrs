<?php

require_once __DIR__ . "/Database.php";

class UserManagement extends Database
{
    public function __construct()
    {
        # Only super and inspector user can see
        if (Main::isAuth() == 2) {
            http_response_code(401);
            die();
        }
    }

    public function add_user()
    {
        # Only super user can add user
        if ($this->user_level != 1) {
            http_response_code(401);
            return [];
        }

        if (
            !Main::verify_params([
                "nama_rs",
                "username",
                "password",
                "alamat_rs",
                "email",
                "latitude",
                "longitude"
            ])
        ) {
            http_response_code(400);
            return [];
        }

        $username = Database::esc_str($_POST['username']);
        $email = Database::esc_str($_POST['email']);

        # Check if user already exist
        $check_user = Database::select("users", ["id"], "username = '$username' OR email = '$email'");
        if (count($check_user) > 0) {
            return [
                "msg" => "already_exist"
            ];
        }

        # Check if file uploaded
        if (!file_exists($_FILES["foto"]['tmp_name']) || !is_uploaded_file($_FILES["foto"]['tmp_name'])) {
            http_response_code(400);
            return ["msg" => "not receiving file"];
        }

        # Check if file is image
        $check = getimagesize($_FILES["foto"]["tmp_name"]);
        if (!is_array($check)) {
            http_response_code(400);
            return ["msg" => "file is not image"];
        }

        # Check file size
        if ($_FILES["foto"]["size"] > 1048576) {
            http_response_code(400);
            return ["msg" => "file too large"];
        }

        # Save file to folder
        $target_dir = __DIR__ . "/../web/images/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0755);
        }
        $basename_file = time() . "_" . basename($_FILES["foto"]["name"]);
        $target_file = $target_dir . $basename_file;
        if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            http_response_code(500);
            return ["msg" => "can't save file, permission?"];
        }

        $insert = Database::single_insert("users", [
            "level" => "2",
            "nama_rs" => $_POST['nama_rs'],
            "username" => $_POST['username'],
            "password" => md5("m3D!" . $_POST['password']),
            "alamat_rs" => $_POST['alamat_rs'],
            "email" => $_POST['email'],
            "latitude" => $_POST['latitude'],
            "longitude" => $_POST['longitude'],
            "path_img" => "/api/web/images/" . $basename_file
        ]);

        // if ($insert === TRUE) {
        //     $inserted_id = Database::get_last_insert_id();
        //     Database::single_insert("users_log", [
        //         "users_id" => $this->user_id,
        //         "ipaddress" => $_SERVER["REMOTE_ADDR"],
        //         "catatan" => "Add user with id " . $inserted_id,
        //     ]);
        // }


        return [
            "msg" => $insert === TRUE ? "success" : "empty"
        ];
    }

    public function get_user_info()
    {
        if (!Main::verify_params(["id"])) {
            http_response_code(400);
            return [];
        }

        $user_info = Database::select(
            "users",
            ["username", "nama_rs", "alamat_rs", "email", "latitude", "longitude"],
            "id = '" . Database::esc_str($_POST['id']) . "'"
        );

        return [
            "msg" => count($user_info) > 0 ? "success" : "empty",
            "data" => $user_info
        ];
    }

    public function edit_user()
    {
        # Only super user can edit user
        if ($this->user_level != 1) {
            http_response_code(401);
            return [];
        }

        if (
            !Main::verify_params([
                "id",
                "username",
                "nama_rs",
                "alamat_rs",
                "email",
                "latitude",
                "longitude"
            ])
        ) {
            http_response_code(400);
            return [];
        }

        $update_base = Database::update("users", [
            "username" => $_POST['username'],
            "nama_rs" => $_POST['nama_rs'],
            "alamat_rs" => $_POST['alamat_rs'],
            "email" => $_POST['email'],
            "latitude" => $_POST['latitude'],
            "longitude" => $_POST['longitude']
        ], "id = '" . Database::esc_str($_POST['id']) . "'");

        if ($update_base === FALSE) {
            http_response_code(500);
            return ["msg" => "failed update basic info"];
        }

        if (
            Main::verify_params([
                "password"
            ])
        ) {
            if ($_POST['password'] != "") {
                $update_password = Database::update("users", [
                    "password" => md5("m3D!" . $_POST['password'])
                ], "id = '" . Database::esc_str($_POST['id']) . "'");
                if ($update_password === FALSE) {
                    http_response_code(500);
                    return ["msg" => "failed update password"];
                }
            }
        }

        # Check if file uploaded
        if (
            file_exists($_FILES["foto"]['tmp_name']) &&
            is_uploaded_file($_FILES["foto"]['tmp_name'])
        ) {
            # Check if file is image
            $check = getimagesize($_FILES["foto"]["tmp_name"]);
            if (!is_array($check)) {
                http_response_code(400);
                return ["msg" => "file is not image"];
            }

            # Check file size
            if ($_FILES["foto"]["size"] > 1048576) {
                http_response_code(400);
                return ["msg" => "file too large"];
            }

            # Save file to folder
            $target_dir = __DIR__ . "/../web/images/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0755);
            }
            $basename_file = time() . "_" . basename($_FILES["foto"]["name"]);
            $target_file = $target_dir . $basename_file;
            if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                http_response_code(500);
                return ["msg" => "can't save file, permission?"];
            }

            # Get old img path
            $old_image = Database::select(
                "users",
                ["path_img"],
                "id = '" . Database::esc_str($_POST['id']) . "'"
            );

            # Remove old img
            if (count($old_image) > 0) {
                if (file_exists(__DIR__ . "/../web/images/" . $old_image["path_img"])) {
                    unlink(__DIR__ . "/../web/images/" . $old_image["path_img"]);
                }
            }

            # Update img path to new one
            $update_image = Database::update("users", [
                "path_img" => $basename_file
            ], "id = '" . Database::esc_str($_POST['id']) . "'");
            if ($update_image === FALSE) {
                http_response_code(500);
                return ["msg" => "failed update image path"];
            }
        }

        // Database::single_insert("users_log", [
        //     "users_id" => $this->user_id,
        //     "ipaddress" => $_SERVER["REMOTE_ADDR"],
        //     "catatan" => "Edit user with id " . Database::esc_str($_POST['id']),
        // ]);


        return ["msg" => "success"];
    }

    public function get_list_user()
    {
        $page_size = isset($_POST['size']) && is_numeric($_POST['size']) ? $_POST['size'] : 10;
        $page_number = isset($_POST['page']) && is_numeric($_POST['page']) ? $_POST['page'] : 1;
        $start_index = ($page_number - 1) * $page_size;

        $total_counter = Database::select(
            "users",
            ["COUNT(*) as total"]
        )['total'];

        $list_user = Database::select_n(
            "users",
            ["id", "nama_rs", "alamat_rs", "latitude", "longitude", "email"],
            "",
            "id ASC",
            $start_index . "," . $page_size
        );

        return [
            "msg" => count($list_user) > 0 ? "success" : "empty",
            "data" => $list_user,
            "total_data" => $total_counter,
            "page_number" => $page_number,
            "page_size" => $page_size,
            "max_page" => ceil($total_counter / $page_size)
        ];
    }

    public function get_list_log_user()
    {
        $page_size = isset($_POST['size']) && is_numeric($_POST['size']) ? $_POST['size'] : 10;
        $page_number = isset($_POST['page']) && is_numeric($_POST['page']) ? $_POST['page'] : 1;
        $start_index = ($page_number - 1) * $page_size;

        $total_counter = Database::select(
            "pressure_setting_changelog, users",
            ["COUNT(*) as total"],
            "users.id = pressure_setting_changelog.users_id"
        )['total'];

        $list_log_user = Database::select(
            "pressure_setting_changelog, users",
            ["pressure_setting_changelog.id as id", "pressure_setting_changelog.created as created", "users.nama_rs as username", "pressure_setting_changelog.catatan as catatan", "pressure_setting_changelog.ipaddress as ipaddress"],
            "users.id = pressure_setting_changelog.users_id",
            "id DESC",
            $start_index . "," . $page_size
        );

        return [
            "msg" => count($list_log_user) > 0 ? "success" : "empty",
            "data" => $list_log_user,
            "total_data" => $total_counter,
            "page_number" => $page_number,
            "page_size" => $page_size,
            "max_page" => ceil($total_counter / $page_size)
        ];
    }

    public function delete_user()
    {
        # Only super user can delete user
        if ($this->user_level != 1) {
            http_response_code(401);
            return [];
        }

        if (!Main::verify_params(["id"])) {
            http_response_code(400);
            return [];
        }

        $db_img_url = Database::select("users", ["path_img"], "id = '" . Database::esc_str($_POST['id']) . "'");
        if (count($db_img_url) == 0) {
            http_response_code(204);
            return ["msg" => "not_found"];
        }
        $img_url = $db_img_url["path_img"];
        if (file_exists(__DIR__ . "/../web/images/" . $img_url)) {
            unlink(__DIR__ . "/../web/images/" . $img_url);
        }
        $delete_user = Database::delete(
            "users",
            "id = '" . Database::esc_str($_POST['id']) . "'"
        );

        // if ($delete_user === TRUE) {
        //     Database::single_insert("users_log", [
        //         "users_id" => $this->user_id,
        //         "ipaddress" => $_SERVER["REMOTE_ADDR"],
        //         "catatan" => "Delete user with id " . Database::esc_str($_POST['id']),
        //     ]);
        // }

        return [
            "msg" => $delete_user === TRUE ? "success" : "failed"
        ];
    }

    public function get_list_device()
    {
        if (!Main::verify_params(["id"])) {
            http_response_code(400);
            return [];
        }

        $list_device_user = Database::select(
            "devices",
            ["id", "jenis", "serial_number", "DATE(tanggal_dipasang) as tanggal_dipasang", "nama_penanggung_jawab"],
            "assign_to_user_id = '" . Database::esc_str($_POST['id']) . "'"
        );

        return [
            "msg" => count($list_device_user) > 0 ? "success" : "empty",
            "data" => $list_device_user
        ];
    }

    public function get_user_rs_name()
    {
        if (!Main::verify_params(["id"])) {
            http_response_code(400);
            return [];
        }

        $user_rs_name = Database::select(
            "users",
            ["nama_rs"],
            "id = '" . Database::esc_str($_POST['id']) . "'"
        );

        return [
            "msg" => count($user_rs_name) > 0 ? "success" : "empty",
            "data" => count($user_rs_name) > 0 ? $user_rs_name["nama_rs"] : ""
        ];
    }

    public function add_device()
    {
        # Only super user can delete user
        if ($this->user_level != 1) {
            http_response_code(401);
            return [];
        }

        if (
            !Main::verify_params([
                "id",
                "jenis",
                "serial_number",
                "tanggal_dipasang",
                "nama_penanggung_jawab",
            ])
        ) {
            http_response_code(400);
            return [];
        }

        $insert_device = Database::single_insert(
            "devices",
            [
                "jenis" => $_POST['jenis'],
                "serial_number" => $_POST['serial_number'],
                "tanggal_dipasang" => $_POST['tanggal_dipasang'],
                "nama_penanggung_jawab" => $_POST['nama_penanggung_jawab'],
                "assign_to_user_id" => $_POST['id']
            ]
        );

        if ($insert_device === FALSE) {
            http_response_code(500);
            return ["msg" => "failed"];
        }

        $id_device = Database::get_last_insert_id();
        switch ($_POST['jenis']) {
            case 'master_alarm':
                if (Database::single_insert("devices_master_alarm_setting", ["devices_id" => $id_device]) === FALSE) {
                    http_response_code(500);
                    return ["msg" => "failed to create new devices_master_alarm_setting"];
                }
                if (Database::single_insert("devices_master_alarm_value", ["devices_id" => $id_device]) === FALSE) {
                    http_response_code(500);
                    return ["msg" => "failed to create new devices_master_alarm_value"];
                }
                break;
            case 'area_alarm':
                if (Database::single_insert("devices_area_alarm_setting", ["devices_id" => $id_device]) === FALSE) {
                    http_response_code(500);
                    return ["msg" => "failed to create new devices_area_alarm_setting"];
                }
                if (Database::single_insert("devices_area_alarm_value", ["devices_id" => $id_device]) === FALSE) {
                    http_response_code(500);
                    return ["msg" => "failed to create new devices_area_alarm_value"];
                }
                break;
            case 'compressed_air':
            case 'medical_vacuum':
                if (Database::single_insert("devices_compressed_air_medical_vacuum_engine_1_status", ["devices_id" => $id_device]) === FALSE) {
                    http_response_code(500);
                    return ["msg" => "failed to create new devices_compressed_air_medical_vacuum_engine_1_status"];
                }
                if (Database::single_insert("devices_compressed_air_medical_vacuum_engine_2_status", ["devices_id" => $id_device]) === FALSE) {
                    http_response_code(500);
                    return ["msg" => "failed to create new devices_compressed_air_medical_vacuum_engine_2_status"];
                }
                break;
        }

        // Database::single_insert("users_log", [
        //     "users_id" => $this->user_id,
        //     "ipaddress" => $_SERVER["REMOTE_ADDR"],
        //     "catatan" => "Add device with id $id_device for user id " . $_POST['id'],
        // ]);

        return ["msg" => "success"];
    }
    public function edit_device()
    {
        # Only super user can delete user
        if ($this->user_level != 1) {
            http_response_code(401);
            return [];
        }

        if (
            !Main::verify_params([
                "id",
                "jenis",
                "serial_number",
                "tanggal_dipasang",
                "nama_penanggung_jawab",
            ])
        ) {
            http_response_code(400);
            return [];
        }

        $update = Database::update(
            "devices",
            [
                "jenis" => $_POST['jenis'],
                "serial_number" => $_POST['serial_number'],
                "tanggal_dipasang" => $_POST['tanggal_dipasang'],
                "nama_penanggung_jawab" => $_POST['nama_penanggung_jawab']
            ],
            "id = '" . Database::esc_str($_POST['id']) . "'"
        );

        // if ($update === TRUE) {
        //     Database::single_insert("users_log", [
        //         "users_id" => $this->user_id,
        //         "ipaddress" => $_SERVER["REMOTE_ADDR"],
        //         "catatan" => "Edit device with id " . $_POST['id'],
        //     ]);
        // }

        return [
            "msg" => $update === TRUE ? "success" : "failed"
        ];
    }

    public function delete_device()
    {
        # Only super user can delete user
        if ($this->user_level != 1) {
            http_response_code(403);
            return [];
        }

        if (!Main::verify_params(["id"])) {
            http_response_code(400);
            return [];
        }

        $data = Database::delete(
            "devices",
            "id = '" . Database::esc_str($_POST['id']) . "'"
        );

        // if ($data === TRUE) {
        //     Database::single_insert("users_log", [
        //         "users_id" => $this->user_id,
        //         "ipaddress" => $_SERVER["REMOTE_ADDR"],
        //         "catatan" => "Delete device with id " . $_POST['id'],
        //     ]);
        // }

        return [
            "msg" => $data === TRUE ? "success" : "failed"
        ];
    }

    public function get_pressure_setting_changelog()
    {
        if (!Main::verify_params(["id"])) {
            http_response_code(400);
            return [];
        }

        $data = Database::select(
            "pressure_setting_changelog A LEFT JOIN devices B ON A.devices_id = B.id",
            [
                "B.serial_number as serial_number",
                "A.devices_id as devices_id",
                "A.nama_ruang as nama_ruang",
                "A.oxy_vl_l as oxy_vl_l",
                "A.oxy_l_n as oxy_l_n",
                "A.oxy_n_h as oxy_n_h",
                "A.nit_oxi_vl_l as nit_oxi_vl_l",
                "A.nit_oxi_l_n as nit_oxi_l_n",
                "A.nit_oxi_n_h as nit_oxi_n_h",
                "A.med_air_vl_l as med_air_vl_l",
                "A.med_air_l_n as med_air_l_n",
                "A.med_air_n_h as med_air_n_h",
                "A.ins_air_vl_l as ins_air_vl_l",
                "A.ins_air_l_n as ins_air_l_n",
                "A.ins_air_n_h as ins_air_n_h",
                "A.cb_dio_vl_l as cb_dio_vl_l",
                "A.cb_dio_l_n as cb_dio_l_n",
                "A.cb_dio_n_h as cb_dio_n_h",
                "A.vac_vl_n as vac_vl_n"
            ],
            "A.id = '" . Database::esc_str($_POST['id']) . "'"
        );
        // $data = Database::select(
        //     "pressure_setting_changelog, devices",
        //     [
        //         "devices.serial_number as serial_number",
        //         "pressure_setting_changelog.devices_id as devices_id",
        //         "pressure_setting_changelog.nama_ruang as nama_ruang",
        //         "pressure_setting_changelog.oxy_vl_l as oxy_vl_l",
        //         "pressure_setting_changelog.oxy_l_n as oxy_l_n",
        //         "pressure_setting_changelog.oxy_n_h as oxy_n_h",
        //         "pressure_setting_changelog.nit_oxi_vl_l as nit_oxi_vl_l",
        //         "pressure_setting_changelog.nit_oxi_l_n as nit_oxi_l_n",
        //         "pressure_setting_changelog.nit_oxi_n_h as nit_oxi_n_h",
        //         "pressure_setting_changelog.med_air_vl_l as med_air_vl_l",
        //         "pressure_setting_changelog.med_air_l_n as med_air_l_n",
        //         "pressure_setting_changelog.med_air_n_h as med_air_n_h",
        //         "pressure_setting_changelog.ins_air_vl_l as ins_air_vl_l",
        //         "pressure_setting_changelog.ins_air_l_n as ins_air_l_n",
        //         "pressure_setting_changelog.ins_air_n_h as ins_air_n_h",
        //         "pressure_setting_changelog.cb_dio_vl_l as cb_dio_vl_l",
        //         "pressure_setting_changelog.cb_dio_l_n as cb_dio_l_n",
        //         "pressure_setting_changelog.cb_dio_n_h as cb_dio_n_h",
        //         "pressure_setting_changelog.vac_vl_n as vac_vl_n"
        //     ],
        //     "pressure_setting_changelog.devices_id = devices.id AND pressure_setting_changelog.id = '" . Database::esc_str($_POST['id']) . "'"
        // );

        return [
            "msg" => count($data) > 0 ? "success" : "empty",
            "data" => count($data) > 0 ? $data : []
        ];
    }
}
