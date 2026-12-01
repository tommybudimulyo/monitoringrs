<?php

require_once __DIR__ . "/Database.php";

class Login extends Database
{
    public function __construct()
    {
        if (!isset($_SESSION)) {
            session_start();
        }
    }

    // public function verify_params($list_params)
    // {
    //     if (is_array($list_params)) {
    //         foreach ($list_params as $k => $v) {
    //             if (!isset($_REQUEST[$v])) {
    //                 return false;
    //             }
    //         }
    //         return true;
    //     }
    //     return isset($_REQUEST[$list_params]);
    // }

    public function register()
    {
        if (!isset($_SESSION['level'])) {
            http_response_code(403);
            return [];
        }

        if ($_SESSION['level'] != 1) {
            http_response_code(403);
            return [];
        }

        if (!Main::verify_params([
            "username",
            "password",
            "nama_rs",
            "alamat_rs",
            "email",
            "latitude",
            "longitude",
            "path_img"
        ])) {
            http_response_code(400);
            return [];
        }

        return ["msg" => (Database::single_insert("users", [
            "username" => $_POST["username"],
            "password" => md5("m3D!" . $_POST["password"]),
            "nama_rs" => $_POST["nama_rs"],
            "alamat_rs" => $_POST["alamat_rs"],
            "email" => $_POST["email"],
            "latitude" => $_POST["latitude"],
            "longitude" => $_POST["longitude"],
            "path_img" => $_POST["path_img"]
        ]) === TRUE ? "success" : "failure")];
    }

    public function login()
    {
        if (!$this->verify_params(["username", "password"])) {
            http_response_code(400);
            return [];
        }
        $username = Database::esc_str($_POST["username"]);
        $password = md5("m3D!" . $_POST["password"]);

        $data = Database::select(
            "users",
            ["id", "level", "nama_rs", "path_img"],
            "username = '$username' AND password = '$password'"
        );

        if (count($data) > 0) {
            $_SESSION['id'] = $data['id'];
            $_SESSION['level'] = $data['level'];
            $_SESSION['nama_rs'] = $data['nama_rs'];
            $_SESSION['path_img'] = $data['path_img'];
        }

        return [
            "msg" => count($data) > 0 ? "success" : "fail"
        ];
    }

    public function logout()
    {
        // remove all session variables
        session_unset();
        // destroy the session
        session_destroy();
        return ["msg" => "success"];
    }
}
