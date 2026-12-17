<?php
	require("session_config.php");
	if (isset($_SESSION['2x'])) {
	    echo "Hello again, " . htmlspecialchars($_SESSION['username']);
	} else {
	    echo "No active session.";
	}
?>
