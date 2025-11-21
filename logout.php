<?php
session_start();
session_unset();
session_destroy();

// Send admin back to admin login.
// If you prefer to send everyone to user login, change to "index.php".
header("Location: index.php");
exit;
