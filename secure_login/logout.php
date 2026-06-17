<?php
require_once 'security.php';
session_unset();
session_destroy();
header('Location: index.html');
exit();
?>
