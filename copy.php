<?php
// Files to be copied
$filesToCopy = ['update.php', 'uploadwp.php'];

// Base directory
$baseDir = '/home/' . get_current_user() . '/domains/';

// Get all matching directories
$directories = glob($baseDir . '*/public_html/');

foreach ($filesToCopy as $sourceFile) {
    if (!file_exists($sourceFile)) {
        die("Source file $sourceFile does not exist.");
    }

    foreach ($directories as $dir) {
        // Construct the destination path
        $destination = $dir . basename($sourceFile);

        // Copy the file and replace if it exists
        if (copy($sourceFile, $destination)) {
            echo "Copied $sourceFile to $destination successfully.\n";
        } else {
            echo "Failed to copy $sourceFile to $destination.\n";
        }
    }
}
?>
