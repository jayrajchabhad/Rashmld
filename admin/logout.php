<?php
session_start();
session_unset();
session_destroy();

// The "../" tells the browser to go out of the admin folder 
// and find login.php in the main Phoprojject folder.
header("Location: ../login.php"); 
exit();
?>