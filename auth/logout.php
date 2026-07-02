<?php
require_once __DIR__ . '/../config/functions.php';
session_destroy();
$_SESSION = [];
redirect('../login.php');
