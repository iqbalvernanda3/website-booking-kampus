<?php
require_once __DIR__.'/includes/functions.php';
if(user()) go_home();
header('Location: /booking_kampus/auth/login.php'); exit;
