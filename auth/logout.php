<?php
require_once '../config/db.php';

$_SESSION = [];
session_destroy();

setcookie('roxe_remember', '', time()-3600, '/');

header('Location: login.php');
exit;