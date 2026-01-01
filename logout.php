<?php
// logout.php – Proses logout
session_start();
session_destroy();
header('Location: index.php');
exit;
?>