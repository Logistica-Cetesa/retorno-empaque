<?php
header('Content-Type: text/plain');
$dir = dirname(__DIR__);
echo "Buscando BOM en: $dir\n";

$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
$count = 0;

foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getRealPath());
        if (str_starts_with($content, "\xEF\xBB\xBF")) {
            echo "BOM encontrado en: " . str_replace($dir, '', $file->getRealPath()) . "\n";
            $count++;
        }
    }
}

echo "Total archivos con BOM: $count\n";
exit;
