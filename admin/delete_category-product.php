<?php

include_once "./config/db.php";
$id = $_GET["id"];
session_start();
$database = new Database();
$database->checklogin();
$database->deleteData("tbl_category_products", "id='$id'", "./manage_category-product.php");
