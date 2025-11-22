<?php
header('Content-Type: text/html; charset=utf-8');
echo '<h2>Debug driver folder</h2>';
echo '<p>PHP version: ' . phpversion() . '</p>';
echo '<p><a href="earnings.php">Buka earnings.php</a></p>';
echo '<h3>Daftar file:</h3><ul>';
foreach (scandir(__DIR__) as $f) {
    if ($f === '.' || $f === '..') continue;
    echo '<li>' . htmlspecialchars($f) . '</li>';
}
echo '</ul>';