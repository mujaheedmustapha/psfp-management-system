<?php

require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/session.php";

require_once __DIR__ . "/functions.php";
require_once __DIR__ . "/auth.php";

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title><?= APP_NAME ?></title>

<link rel="icon"
href="<?= BASE_URL ?>assets/images/logo.png">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="<?= BASE_URL ?>assets/css/admin.css">

</head>

<body>

<div class="wrapper">