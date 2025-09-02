<?php
// Test file untuk memeriksa redirect
echo "Testing redirect...<br>";
echo "Current URL: " . $_SERVER['REQUEST_URI'] . "<br>";
echo "Script Name: " . $_SERVER['SCRIPT_NAME'] . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";

// Cek apakah mod_rewrite aktif
if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    if (in_array('mod_rewrite', $modules)) {
        echo "mod_rewrite is ENABLED<br>";
    } else {
        echo "mod_rewrite is DISABLED<br>";
    }
} else {
    echo "Cannot check mod_rewrite status<br>";
}

// Redirect manual jika diperlukan
if (isset($_GET['redirect'])) {
    header("Location: admin/login.php");
    exit();
}
?>

<br>
<a href="?redirect=1">Test Manual Redirect</a><br>
<a href="admin/login.php">Direct Link to Login</a>
