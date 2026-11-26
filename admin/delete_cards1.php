<?php

include_once "./config/db.php";
$id = $_GET["id"];
session_start();
$database = new Database();
$database->checklogin();
$database->deleteData("tbl_cards1", "id='$id'", "./manage_cards1.php");
