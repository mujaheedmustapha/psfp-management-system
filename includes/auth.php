<?php

/**
 * ==========================================
 * PSFP AUTHENTICATION
 * ==========================================
 */

require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/session.php";

if (!isset($_SESSION['admin_id'])) {

    header("Location: " . BASE_URL . "login.php");

    exit();

}