<?php
$files = [
    'index.html',
    'meniu.html',
    'Galerie.html',
    'Evenimente.html',
    'Contact.html'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        // Update navigation links
        $content = str_replace('href="/desprenoi.php"', 'href="/desprenoi.php"', $content);
        // Update footer links
        $content = str_replace('href="desprenoi.php"', 'href="desprenoi.php"', $content);
        file_put_contents($file, $content);
    }
}

echo "Links updated successfully!\n";
?> 