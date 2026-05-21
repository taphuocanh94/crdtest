<?php

$sourceDir = __DIR__;
$zipFile = __DIR__ . '/backup.zip';

// Các thư mục cần loại trừ
$excludeDirs = [
    'web_ccn_nonglam',
    'wp-content/uploads',
    'wp-content/cache',
];

// Các file cần loại trừ
$excludeFiles = [
    'backup.zip',
];

$zip = new ZipArchive();

if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    die("Không thể tạo file zip");
}

$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($sourceDir, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);

foreach ($files as $file) {

    $filePath = $file->getRealPath();

    // Đường dẫn tương đối trong file zip
    $relativePath = substr($filePath, strlen($sourceDir) + 1);

    // Chuẩn hóa slash
    $relativePath = str_replace('\\', '/', $relativePath);

    // Kiểm tra loại trừ thư mục
    $skip = false;

    foreach ($excludeDirs as $dir) {
        if (strpos($relativePath, $dir . '/') === 0 ||
            strpos($relativePath, '/' . $dir . '/') !== false) {
            $skip = true;
            break;
        }
    }

    if ($skip) {
        continue;
    }

    // Loại trừ file
    if (in_array(basename($filePath), $excludeFiles)) {
        continue;
    }

    if ($file->isDir()) {
        $zip->addEmptyDir($relativePath);
    } else {
        $zip->addFile($filePath, $relativePath);
    }
}

$zip->close();

echo "Đã tạo: " . $zipFile;