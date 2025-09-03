<?php
// Base directory
$baseDir = '/home/' . get_current_user() . '/domains/';

// Get all matching directories
$directories = glob($baseDir . '*/public_html/');

foreach ($directories as $dir) {
    // Full path to the license.txt file in the current directory
    $licenseFile = $dir . 'update.php';
    
    // Check if the file exists
    if (file_exists($licenseFile)) {
        // Attempt to delete the file
        if (unlink($licenseFile)) {
            echo "Deleted $licenseFile successfully.\n";
        } else {
            echo "Failed to delete $licenseFile.\n";
        }
    } else {
        echo "$licenseFile does not exist.\n";
    }
}
?>