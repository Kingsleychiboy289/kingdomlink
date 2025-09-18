<?php
session_start();
session_unset();
session_destroy();
header('Location: /kingdomlink/auth/login.php');
exit;