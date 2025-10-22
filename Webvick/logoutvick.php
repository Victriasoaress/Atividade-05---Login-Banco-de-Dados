<?php
session_start();
session_destroy();

header('Location: loginvick.php');
exit;
?>