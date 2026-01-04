<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/session.php';
session_destroy();
header('Location: ' . base_url('index.php'));
exit;
