<?php

function remove_htaccess($dir) {
  $files = scandir($dir);
  foreach ($files as $file) {
    if ($file == '.' || $file == '..') {
      continue;
    }
    $filePath = $dir . '/' . $file;
    if (is_dir($filePath)) {
      remove_htaccess($filePath);
    } elseif ($file == '.htaccess') {
      unlink($filePath);
      echo "Removed .htaccess file from $dir\n";
    }
  }
}

$rootDir = '/home'; // replace with your directory path
remove_htaccess($rootDir);

?>