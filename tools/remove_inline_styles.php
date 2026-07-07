<?php
$root = __DIR__ . '/../resources/views';
$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$files = [];
foreach ($rii as $file) {
    if ($file->isDir()) continue;
    if (preg_match('/\.blade\.php$/', $file->getFilename())) {
        $files[] = $file->getPathname();
    }
}
foreach ($files as $f) {
    $orig = file_get_contents($f);
    $updated = preg_replace('/\s*style="[^"]*"/i', '', $orig);
    // remove empty class attributes left by removal of style? keep as is
    if ($updated !== $orig) {
        file_put_contents($f, $updated);
        echo "Updated: $f\n";
    }
}
echo "Done\n";
