<?php
session_start();
session_destroy();

header("Location: menus.php");
exit();
?>