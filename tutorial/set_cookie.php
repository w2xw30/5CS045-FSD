<?php
require("session_config.php");
setcookie("username", "2x", time() + 3600, "/");
echo "Cookie has been set!";
?>