<?php
require_once __DIR__ . "/../auth.php";
session_unset();
setcookie(session_name(),"",time()-3600,"/");
session_destroy();
header("Location: ../Views/login.php");
exit;