<?php

include_once "./config/db.php";
$id = $_GET["id"];
session_start();
$database = new Database();
$database->checklogin();
$database->deleteData("tbl_contact_form", "id='$id'", "./manage_contact-form.php");
