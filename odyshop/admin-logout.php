<?php
session_start();

/**
 * Admin Odhlášení
 * Odenthal Autobazar
 */

// Zrušení session
session_unset();
session_destroy();

// Přesměrování na login
header('Location: admin-login.php?logout=1');
exit;

?>
