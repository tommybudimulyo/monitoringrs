<?php

require_once __DIR__ . "/Database.php";

class Profile extends Database
{
    public function __construct()
    {
        Main::isAuth();
    }

    public function get_my_user_settings()
    {
        $user = Database::select_n(
            "users",
            ['username', 'nama_rs', 'email', 'alamat_rs', 'path_img'],
            "id = '$this->user_id'"
        );

        return [
            "msg" => count($user) > 0 ? "success" : "empty",
            "data" => count($user) > 0 ? $user[0] : []
        ];
    }

    public function update_my_user()
    {
        if (
            !Main::verify_params([
                "username",
                "password",
                "nama_rs",
                "email",
                "alamat_rs"
            ])
        ) {
            http_response_code(400);
            return ["msg" => "invalid params"];
        }

        $data_update = [
            "nama_rs" => $_POST['nama_rs'],
            "email" => $_POST['email'],
            "alamat_rs" => $_POST['alamat_rs']
        ];

        $username = trim(Database::esc_str($_POST['username']));
        if ($username != "") {
            $check_user = Database::select_n("users", ["id"], "username = '$username'");
            if (count($check_user) > 0) {
                return [
                    "msg" => "username_already_exist"
                ];
            }
            $data_update['username'] = $username;
        }

        $password = trim(Database::esc_str($_POST['password']));
        if ($password != "") {
            $password = md5("m3D!" . $_POST['password']);
            $data_update['password'] = $password;
        }

        $target_file = "";

        # Check if file uploaded
        if (
            file_exists($_FILES["new_photo"]['tmp_name']) &&
            is_uploaded_file($_FILES["new_photo"]['tmp_name'])
        ) {
            # Check if file is image
            $check = getimagesize($_FILES["new_photo"]["tmp_name"]);
            if (!is_array($check)) {
                http_response_code(400);
                return ["msg" => "file is not image"];
            }

            # Check file size
            if ($_FILES["new_photo"]["size"] > 1048576) {
                http_response_code(400);
                return ["msg" => "file too large"];
            }

            # Save file to folder
            $target_dir = __DIR__ . "/../web/images/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0755);
            }
            $basename_file = time() . "_" . basename($_FILES["new_photo"]["name"]);
            $target_file = $target_dir . $basename_file;
            if (!move_uploaded_file($_FILES["new_photo"]["tmp_name"], $target_file)) {
                http_response_code(500);
                return ["msg" => "can't save file, permission?"];
            }
            $data_update["path_img"] = "/api/web/images/" . $basename_file;
        }

        if ($target_file != "") {
            $old_photo = Database::select_n("users", ['path_img'], "id = '$this->user_id'");
            $old_photo_path = "";
            if (count($old_photo) <= 0) {
                http_response_code(404);
                # delete new photo
                unlink($target_file);
                return ["msg" => "old_photo_not_found"];
            }
            $old_photo_path = $old_photo[0]['path_img'];
            unlink(__DIR__ . "/../../" . $old_photo_path);
            $_SESSION['path_img'] = $data_update["path_img"];
        }

        $update = Database::update("users", $data_update, "id = '$this->user_id'");

        if ($update) {
            $_SESSION['nama_rs'] = $_POST['nama_rs'];
        }

        return [
            "msg" => $update ? "success" : "failed"
        ];
    }
}
