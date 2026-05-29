<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/config/helpers.php';

AuthController::logout();
redirect('login.php');
