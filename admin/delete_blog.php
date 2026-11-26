<?php

include_once "./config/db.php";
$id = $_GET["id"];
session_start();
$database = new Database();
$database->checklogin();
$database->deleteData("tbl_blog", "id='$id'", "./manage_blog.php");
