<?php
require_once '../includes/session.php';

destroySession();
header("Location: ../index.php");
exit();
?>
