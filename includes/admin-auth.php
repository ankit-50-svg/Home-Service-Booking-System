<?php

session_start();

/*
Check Admin Login
*/

if (!isset($_SESSION["admin_id"])) {

    header("Location: ../login.php");
    exit;
}