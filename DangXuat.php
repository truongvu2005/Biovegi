<?php
session_start();
session_unset();
session_destroy();
header("Location: TrangChu.php");
exit();
?>