<?php
session_start();

// Hapus semua data session
session_unset();
session_destroy();

// Redirect ke login dengan pesan
header("Location: login.php?pesan=logout");
exit;
?>