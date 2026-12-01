<?php
class Main
{
    # 1 Super, 2 Admin, 3 Inspector
    public $user_level;
    public $user_id;

    # Verify authentication
    public function isAuth()
    {
        if (!isset($_SESSION)) {
            session_start();
        }
        if (
            !isset($_SESSION['level']) ||
            !isset($_SESSION['id'])
        ) {
            http_response_code(401);
            die();
        }
        if (
            $_SESSION['level'] == "" ||
            $_SESSION['id'] == ""
        ) {
            http_response_code(401);
            die();
        }
        $this->user_level = (int)$_SESSION['level'];
        $this->user_id = (int)$_SESSION['id'];
        return (int)$_SESSION['level'];
    }

    # Verify parameters
    public function verify_params($list_params)
    {
        if (is_array($list_params)) {
            foreach ($list_params as $k => $v) {
                if (!isset($_REQUEST[$v])) {
                    return false;
                }
            }
            return true;
        }
        return isset($_REQUEST[$list_params]);
    }
}
