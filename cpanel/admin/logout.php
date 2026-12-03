<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
unset($_SESSION['user']);
redirect(SITE_URL . '/admin/login.php');
