<?php
session_start();
require_once __DIR__ . '/app/controllers/HomeController.php';
(new HomeController())->index();
?>