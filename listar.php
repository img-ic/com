<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$baseDir = __DIR__;
$ignoredFiles = ['index.html', 'listar.php', 'archivos.json', '.htaccess', '.DS_Store', 'Thumbs.db'];
$result = [];

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($baseDir, RecursiveDirectoryIterator::SKIP_DOTS)
);

foreach ($iterator as $file) {
    if (!$file->isFile()) continue;
    $filename = $file->getFilename();
    if (in_array($filename, $ignoredFiles, true) || $filename[0] === '.') continue;

    $relativePath = substr($file->getPathname(), strlen($baseDir) + 1);
    $relativePath = str_replace('\\', '/', $relativePath);
    $result[] = $relativePath;
}

sort($result, SORT_NATURAL | SORT_FLAG_CASE);
echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
