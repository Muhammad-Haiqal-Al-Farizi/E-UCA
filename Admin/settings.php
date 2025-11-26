<?php
session_start();
require_once '../Config/database.php';
require_once '../Config/functions.php';
cek_login();
cek_role('admin');

$success = '';
$error = '';
?>
<html>
    <h1> Maaf Yaaawww Masih dalam pengembangan juga heheh </h1>
</html>