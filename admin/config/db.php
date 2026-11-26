<?php
class Database
{
    private $dbhost = "localhost";
    private $dbuser = "root";
    private $dbpass = "";
    private $dbname = "chamak-care";
    private $mysql;
    private $data = [];
    public function __construct()
    {
        $this->mysql = new mysqli($this->dbhost, $this->dbuser, $this->dbpass, $this->dbname);
        if ($this->mysql->connect_error) {
            die("Connection failed: " . $this->mysql->connect_error);
        }
    }
    public function insertData($table_name, $param = array(), $img = null)
    {
        $table_keys = implode(",", array_keys($param));
        $table_values = implode("','", array_map(array($this->mysql, 'real_escape_string'), array_values($param)));
        if ($img !== null) {
            $img_path = "assets/images/" . basename($img);
            move_uploaded_file($_FILES["img"]["tmp_name"], $img_path);
            $table_keys .= ", img";
            $table_values .= "','{$img_path}";
        }
        $insert_query = "INSERT INTO $table_name ($table_keys) VALUES ('$table_values')";
        if ($this->mysql->query($insert_query)) {
            $this->fetchData($table_name);
            return true;
        } else {
            return false;
        }
    }
    public function fetchData($table_name, $condition = null)
    {
        $select_query = "SELECT * FROM $table_name";
        if ($condition != null) {
            $select_query .= " WHERE $condition";
        }
        $connect_query = $this->mysql->query($select_query);
        $this->data = $connect_query ? $connect_query->fetch_all(MYSQLI_ASSOC) : [];
    }
    public function getData()
    {
        return $this->data;
    }
    public function verifyUser($table_name, $condition)
    {
        $select_query = "SELECT * FROM $table_name WHERE $condition";
        $connect_query = $this->mysql->query($select_query);
        if (mysqli_num_rows($connect_query)) {
            return true;
        }
    }
    public function checklogin()
    {
        if (!isset($_SESSION["username"]) && empty($_SESSION["username"])) {
            header("location:./");
        }
    }
    public function updateData($table_name, $param = array(), $condition = null, $filename = null, $img = null)
    {
        $set_clause = implode(",", array_map(function ($key, $value) {
            return "$key='" . $this->mysql->real_escape_string($value) . "'";
        }, array_keys($param), array_values($param)));
        if ($img !== null) {
            $img_path = "assets/images/" . basename($img);
            move_uploaded_file($_FILES["img"]["tmp_name"], $img_path);
            $set_clause .= ", img='{$img_path}'";
        }
        $update_query = "UPDATE $table_name SET $set_clause WHERE $condition";
        if ($this->mysql->query($update_query)) {
            $this->fetchData($table_name);
            header("location:" . $filename);
            return true;
        } else {
            return false;
        }
    }
    public function deleteData($table_name, $condition, $filename)
    {
        $delete_query = "DELETE FROM $table_name WHERE $condition";
        if ($this->mysql->query($delete_query)) {
            $this->fetchData($table_name);
            header("location:" . $filename);
            return true;
        } else {
            return false;
        }
    }
    public function __destruct()
    {
        $this->mysql->close();
    }
}
