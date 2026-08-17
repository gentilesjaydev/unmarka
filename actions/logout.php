<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../core/auth.php';

logoutUser();
header("Location: " . APP_URL . "/index.php");
exit;
