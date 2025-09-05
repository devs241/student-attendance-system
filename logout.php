<?php
require_once 'database.php';
require_once 'Auth.php';

$db = (new Database())->getConnection();
$auth = new Auth($db);

$auth->logout();
header("Location: login.php");
exit();
?>