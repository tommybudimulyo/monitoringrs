<?php
require_once __DIR__ . "/Main.php";

class Database extends Main
{
    private $_connection;
    private static $_instance; //The single instance
    private $_host = "localhost";
    private $_username = "u212660426_mamedicalv4";
    private $_password = "hY5\$Q5;0U";
    private $_database = "u212660426_mamedicalv4";

    public static function getInstance()
    {
        if (!self::$_instance) { // If no instance then make one
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    // Magic method clone is empty to prevent duplication of connection
    private function __clone()
    {
    }

    // Get mysqli connection
    public function getConnection()
    {
        return $this->_connection;
    }

    public function __construct()
    {
        $this->_connection = new mysqli(
            $this->_host,
            $this->_username,
            $this->_password,
            $this->_database
        );

        // Error handling
        if (mysqli_connect_error()) {
            http_response_code(500);
            die("Terdapat masalah pada database");
        }
    }

    // Prevent escape string
    public function esc_str($val)
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        return mysqli_real_escape_string($conn, $val);
    }

    // Run query
    public function qry($query)
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        return mysqli_query($conn, $query);
    }

    // Get Id generated from insert command
    public function get_last_insert_id()
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        return mysqli_insert_id($conn);
    }

    // For ordinary select query
    public function select($table_name, $arr_field, $where_sql = "", $order_sql = "", $limit_sql = "")
    {
        $base_sql = "SELECT ";
        if ($arr_field != null) {
            $c = 0;
            foreach ($arr_field as $v) {
                if ($c != 0)
                    $base_sql .= ",";
                $c++;
                $base_sql .= $v;
            }
        } else {
            $base_sql .= "*";
        }
        $base_sql .= " FROM ";
        $base_sql .= $table_name;
        if ($where_sql != "") {
            $base_sql .= " WHERE ";
            $base_sql .= $where_sql;
        }
        if ($order_sql != "") {
            $base_sql .= " ORDER BY ";
            $base_sql .= $order_sql;
        }
        if ($limit_sql != "") {
            $base_sql .= " LIMIT ";
            $base_sql .= $limit_sql;
        }
        $result = $this->qry($base_sql);
        if (mysqli_num_rows($result) < 1) {
            return [];
        }
        if (mysqli_num_rows($result) == 1) {
            return mysqli_fetch_assoc($result);
        }
        $ret = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $ret[] = $row;
        }
        return $ret;
    }

    public function select_n($table_name, $arr_field, $where_sql = "", $order_sql = "", $limit_sql = "")
    {
        $base_sql = "SELECT ";
        if ($arr_field != null) {
            $c = 0;
            foreach ($arr_field as $v) {
                if ($c != 0)
                    $base_sql .= ",";
                $c++;
                $base_sql .= $v;
            }
        } else {
            $base_sql .= "*";
        }
        $base_sql .= " FROM ";
        $base_sql .= $table_name;
        if ($where_sql != "") {
            $base_sql .= " WHERE ";
            $base_sql .= $where_sql;
        }
        if ($order_sql != "") {
            $base_sql .= " ORDER BY ";
            $base_sql .= $order_sql;
        }
        if ($limit_sql != "") {
            $base_sql .= " LIMIT ";
            $base_sql .= $limit_sql;
        }
        $result = $this->qry($base_sql);
        if (mysqli_num_rows($result) < 1) {
            return [];
        }
        $ret = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $ret[] = $row;
        }
        return $ret;
    }



    // For custom select query
    public function select_c($query)
    {
        $result = $this->qry($query);
        if (mysqli_num_rows($result) < 1) {
            return [];
        }
        if (mysqli_num_rows($result) == 1) {
            return mysqli_fetch_assoc($result);
        }
        $ret = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $ret[] = $row;
        }
        return $ret;
    }

    // Do update query
    public function update($table_name, $obj_set, $where_sql = "")
    {
        $base_sql = "UPDATE $table_name SET ";
        $c = 0;
        foreach ($obj_set as $i => $v) {
            if ($c != 0)
                $base_sql .= ",";
            $c++;
            $base_sql .= $i;
            $base_sql .= "='";
            $base_sql .= $this->esc_str($v);
            $base_sql .= "'";
        }
        if ($where_sql != "") {
            $base_sql .= " WHERE ";
            $base_sql .= $where_sql;
        }
        return $this->qry($base_sql);
    }

    // Do insert single value query
    function single_insert($table_name, $obj_val, $extra_sql = "")
    {
        $field_sql = "";
        $value_sql = "";
        $c = 0;
        foreach ($obj_val as $i => $v) {
            if ($c != 0)
                $field_sql .= ",";
            if ($c != 0)
                $value_sql .= ",";
            $c++;
            $field_sql .= $i;
            $value_sql .= "'" . $this->esc_str($v) . "'";
        }
        $base_sql = "INSERT INTO $table_name ($field_sql) VALUES ($value_sql) $extra_sql";
        return $this->qry($base_sql);
    }

    public function on_duplicate_builder_sql($obj_set)
    {
        $base_sql = "ON DUPLICATE KEY UPDATE ";
        $c = 0;
        foreach ($obj_set as $i => $v) {
            if ($c != 0)
                $base_sql .= ",";
            $c++;
            $base_sql .= $i;
            $base_sql .= "='";
            $base_sql .= $this->esc_str($v);
            $base_sql .= "'";
        }
        return $base_sql;
    }

    // Delete data from table
    public function delete($table_name, $where_sql = "")
    {
        $base_sql = "DELETE FROM $table_name";
        if ($where_sql != "") {
            $base_sql .= " WHERE ";
            $base_sql .= $where_sql;
        }
        return $this->qry($base_sql);
    }
}
