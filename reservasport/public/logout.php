<?php
require_once __DIR__ . '/../config/functions.php';
session_destroy();
header("Location: index.php");
exit;
