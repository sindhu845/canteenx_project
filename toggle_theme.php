<?php
session_start();

if (!isset($_SESSION['theme'])) {
    $_SESSION['theme'] = 'light';
}

// Toggle theme
$_SESSION['theme'] = ($_SESSION['theme'] === 'light') ? 'dark' : 'light';

echo $_SESSION['theme'];
?>