<?php
require_once __DIR__ . "/../auth.php";
postOnly();
session_unset();
setcookie(session_name(), "", time() - 3600, $cookiePath);
session_destroy();
header("Location: ../View/event-index.php");
exit;
